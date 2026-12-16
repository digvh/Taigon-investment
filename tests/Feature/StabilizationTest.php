<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StabilizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load_successfully(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/products')->assertStatus(200);
        $this->get('/about')->assertStatus(200);
        $this->get('/terms')->assertStatus(200);
        $this->get('/privacy')->assertStatus(200);
        $this->get('/track')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
        $this->get('/forgot-password')->assertStatus(200);
    }

    public function test_debug_test_mail_route_is_removed(): void
    {
        $this->get('/test-mail')->assertStatus(404);
    }

    public function test_registration_blocks_admin_role_escalation_and_populates_full_name(): void
    {
        $response = $this->post('/register', [
            'username' => 'newbuyer',
            'phone' => '712345678',
            'address' => 'Arusha, Tanzania',
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
            'role' => 'admin',
            'terms' => '1',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('users', ['username' => 'newbuyer']);

        $valid = $this->post('/register', [
            'username' => 'newbuyer',
            'phone' => '712345678',
            'address' => 'Arusha, Tanzania',
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
            'role' => 'customer',
            'terms' => '1',
        ]);

        $valid->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', [
            'username' => 'newbuyer',
            'full_name' => 'newbuyer',
            'role' => 'customer',
            'is_active' => false,
        ]);
    }

    public function test_cart_add_update_and_remove_work_with_carts_table(): void
    {
        $user = User::factory()->create();
        $category = Category::create([
            'categories_name' => 'Laptops',
            'status' => 'active',
        ]);
        $product = Product::create([
            'name' => 'Dell Latitude 5420',
            'price' => 1200000,
            'quantity' => 5,
            'category' => $category->categories_name,
            'status' => 'active',
        ]);

        $this->actingAs($user)->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertRedirect(route('cart.index'));

        $cartItem = Cart::where('user_id', $user->id)->where('product_id', $product->id)->firstOrFail();

        $this->actingAs($user)->put(route('cart.update', $cartItem), [
            'quantity' => 3,
        ])->assertRedirect(route('cart.index'));

        $this->assertDatabaseHas('carts', [
            'id' => $cartItem->id,
            'quantity' => 3,
        ]);

        $this->actingAs($user)->delete(route('cart.remove', $cartItem))
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseMissing('carts', ['id' => $cartItem->id]);
    }

    public function test_admin_low_stock_route_and_product_edit_load(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create([
            'categories_name' => 'Networking',
            'status' => 'active',
        ]);
        $product = Product::create([
            'name' => 'UniFi AP AC Pro',
            'price' => 280000,
            'quantity' => 3,
            'category' => $category->categories_name,
            'status' => 'active',
        ]);

        $this->actingAs($admin)->get(route('admin.products.low-stock'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.products.edit', $product))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
    }

    public function test_courier_dashboard_and_status_update_work(): void
    {
        $courier = User::factory()->create(['role' => 'courier']);
        $customer = User::factory()->create(['role' => 'customer']);
        $order = Order::create([
            'tracking_id' => 'TGN-TEST1234',
            'user_id' => $customer->id,
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '0712345678',
            'city' => 'Arusha',
            'state' => 'Arusha',
            'address' => 'Clock Tower',
            'order_status' => Order::STATUS_PROCESSING,
            'total_amount' => 100000,
            'courier_id' => $courier->id,
        ]);

        $this->actingAs($courier)->get(route('courier.dashboard'))->assertStatus(200);

        $this->actingAs($courier)->put(route('courier.orders.update-status', $order), [
            'status' => Order::STATUS_SHIPPED,
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'order_status' => Order::STATUS_SHIPPED,
        ]);
    }

    public function test_contact_form_saves_message_sanitizes_xss_and_blocks_honeypot_spam(): void
    {
        // Valid message persists cleanly (ContactMessage fillable works) and strips HTML tags
        $res = $this->post('/contact', [
            'name' => 'Amina <script>alert(1)</script>Hassan',
            'email' => 'amina@example.com',
            'phone' => '+255 740 610 143',
            'subject' => 'Sales',
            'message' => 'Hello, I want to buy <b>2</b> Dell laptops.',
        ]);

        $res->assertRedirect(route('contact'));
        $res->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Amina alert(1)Hassan',
            'email' => 'amina@example.com',
            'subject' => 'Sales',
            'status' => 'new',
        ]);

        // Honeypot spam submission is ignored and never stored
        $this->post('/contact', [
            'website' => 'https://spam-bot.example',
            'name' => 'Spammer Bot',
            'email' => 'spam@example.com',
            'subject' => 'Sales',
            'message' => 'Buy cheap clicks now!',
        ])->assertRedirect(route('contact'));

        $this->assertDatabaseMissing('contact_messages', [
            'email' => 'spam@example.com',
        ]);
    }

    public function test_registration_normalizes_tanzanian_phone_and_forgot_password_prevents_enumeration(): void
    {
        $this->post('/register', [
            'username' => 'tz_buyer',
            'phone' => '0740610143',
            'address' => '<b>Njiro</b>, Arusha',
            'password' => 'Pass<Word>123',
            'password_confirmation' => 'Pass<Word>123',
            'terms' => '1',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'username' => 'tz_buyer',
            'phone' => '740610143',
            'address' => 'Njiro, Arusha',
        ]);

        // Password with special characters wasn't corrupted by SanitizeInputMiddleware
        $user = User::where('username', 'tz_buyer')->firstOrFail();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('Pass<Word>123', $user->password));

        // Forgot password returns generic message for unknown email (no enumeration)
        $this->post('/forgot-password', [
            'email' => 'nonexistent@example.com',
        ])->assertSessionHas('success');
    }
}
