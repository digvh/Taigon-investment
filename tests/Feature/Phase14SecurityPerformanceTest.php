<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase14SecurityPerformanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_and_role_middleware_enforcement(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200)
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy');

        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($customer)->get(route('admin.payments.index'))->assertStatus(403);
        $this->actingAs($customer)->get(route('courier.dashboard'))->assertStatus(403);
    }

    public function test_idor_policies_and_overselling_guards(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $intruder = User::factory()->create(['role' => 'customer']);
        $category = Category::create(['categories_name' => 'Printers & Scanners', 'status' => 'active']);

        $limitedProduct = Product::create([
            'name' => 'HP LaserJet M404dn',
            'price' => 850000,
            'quantity' => 2,
            'category' => $category->categories_name,
            'status' => 'active',
        ]);

        $inactiveProduct = Product::create([
            'name' => 'Archived Printer',
            'price' => 100000,
            'quantity' => 5,
            'category' => $category->categories_name,
            'status' => 'inactive',
        ]);

        // Cannot add inactive product or quantity exceeding stock (prevents overselling)
        $this->actingAs($owner)->post(route('cart.add'), [
            'product_id' => $inactiveProduct->id,
            'quantity' => 1,
        ])->assertRedirect();
        $this->assertEquals(0, Cart::count());

        $this->actingAs($owner)->post(route('cart.add'), [
            'product_id' => $limitedProduct->id,
            'quantity' => 5,
        ])->assertRedirect();
        $this->assertEquals(0, Cart::count());

        // Valid quantity adds cleanly
        $this->actingAs($owner)->post(route('cart.add'), [
            'product_id' => $limitedProduct->id,
            'quantity' => 2,
        ])->assertRedirect(route('cart.index'));
        $cartItem = Cart::firstOrFail();

        // Intruder cannot tamper with owner's Cart, Order, or Address
        $this->actingAs($intruder)->put(route('cart.update', $cartItem), ['quantity' => 1])->assertStatus(403);
        $this->actingAs($intruder)->delete(route('cart.remove', $cartItem))->assertStatus(403);

        $address = UserAddress::create([
            'user_id' => $owner->id,
            'label' => 'Office',
            'recipient_name' => 'Owner',
            'phone' => '+255700000000',
            'city' => 'Arusha',
            'region' => 'Arusha',
            'address_line' => 'Sokoine Road',
            'is_default' => true,
        ]);
        $this->actingAs($intruder)->delete(route('customer.addresses.destroy', $address))->assertStatus(403);

        $order = Order::create([
            'tracking_id' => 'TRK-SEC-001',
            'user_id' => $owner->id,
            'first_name' => 'Owner',
            'last_name' => 'User',
            'email' => 'owner@example.com',
            'phone' => '+255700000000',
            'city' => 'Arusha',
            'state' => 'Arusha',
            'address' => 'Sokoine',
            'order_status' => Order::STATUS_PENDING,
            'order_date' => now(),
            'subtotal_amount' => 850000,
            'discount_amount' => 0,
            'delivery_fee' => 0,
            'total_amount' => 850000,
            'notification_method' => 'email',
        ]);
        $this->actingAs($intruder)->get(route('customer.orders.invoice', $order))->assertStatus(403);
        $this->actingAs($intruder)->post(route('customer.orders.reorder', $order))->assertStatus(403);
    }
}
