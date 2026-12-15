<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Phase4WishlistAndCustomerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_wishlist_syncs_on_login_and_moves_to_cart(): void
    {
        $category = Category::create(['categories_name' => 'Printers & Scanners', 'status' => 'active']);
        $product = Product::create([
            'name' => 'HP LaserJet Pro M404dn',
            'price' => 850000,
            'quantity' => 5,
            'category' => $category->categories_name,
            'status' => 'active',
        ]);

        $this->postJson(route('wishlist.add'), ['product_id' => $product->id])
            ->assertStatus(200)
            ->assertJson(['status' => 'added', 'count' => 1]);

        $this->get(route('wishlist.index'))
            ->assertStatus(200)
            ->assertSee('HP LaserJet Pro M404dn');

        $user = User::factory()->create([
            'username' => 'buyer1',
            'password' => Hash::make('Password123!'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $this->post('/login', [
            'username' => 'buyer1',
            'password' => 'Password123!',
        ])->assertRedirect(route('home'));

        $this->assertDatabaseHas('wishlists', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
        $this->assertEmpty(session('guest_wishlist', []));

        $this->actingAs($user)
            ->post(route('wishlist.move-to-cart', $product))
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
        $this->assertDatabaseMissing('wishlists', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_saved_addresses_crud_and_idor_protection(): void
    {
        $userA = User::factory()->create(['role' => 'customer']);
        $userB = User::factory()->create(['role' => 'customer']);

        $this->actingAs($userA)->post(route('customer.addresses.store'), [
            'label' => 'Office',
            'recipient_name' => 'Amina Mushi',
            'phone' => '0712345678',
            'city' => 'Arusha',
            'region' => 'Arusha',
            'address_line' => 'Njiro Complex Block B',
        ])->assertRedirect();

        $address = UserAddress::where('user_id', $userA->id)->firstOrFail();
        $this->assertTrue($address->is_default);

        // User B cannot delete or modify User A's address
        $this->actingAs($userB)
            ->delete(route('customer.addresses.destroy', $address))
            ->assertStatus(403);
    }

    public function test_customer_can_reorder_and_download_invoice(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $otherUser = User::factory()->create(['role' => 'customer']);
        $category = Category::create(['categories_name' => 'Network Equipment', 'status' => 'active']);
        $product = Product::create([
            'name' => 'TP-Link Gigabit Router',
            'price' => 120000,
            'quantity' => 10,
            'category' => $category->categories_name,
            'status' => 'active',
        ]);

        $order = Order::create([
            'tracking_id' => 'TGN-INV9999',
            'user_id' => $user->id,
            'first_name' => 'John',
            'last_name' => 'Mollel',
            'email' => 'john@example.com',
            'phone' => '0755112233',
            'city' => 'Arusha',
            'state' => 'Arusha',
            'address' => 'Kaloleni',
            'order_status' => Order::STATUS_DELIVERED,
            'total_amount' => 240000,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 120000,
        ]);

        $this->actingAs($user)
            ->get(route('customer.orders.invoice', $order))
            ->assertStatus(200)
            ->assertSee('INV-TGN-INV9999')
            ->assertSee('TP-Link Gigabit Router');

        $this->actingAs($user)
            ->get(route('customer.orders.invoice', ['order' => $order->id, 'download' => 1]))
            ->assertStatus(200)
            ->assertHeader('Content-Disposition', 'attachment; filename="taigon-invoice-TGN-INV9999.html"');

        $this->actingAs($otherUser)
            ->get(route('customer.orders.invoice', $order))
            ->assertStatus(403);

        $this->actingAs($user)
            ->post(route('customer.orders.reorder', $order))
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }
}
