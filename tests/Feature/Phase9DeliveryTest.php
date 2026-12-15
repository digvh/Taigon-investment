<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase9DeliveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_delivery_zones_fees_and_estimated_dates_vary_by_location(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $category = Category::create(['categories_name' => 'Network Equipment', 'status' => 'active']);
        $router = Product::create([
            'name' => 'MikroTik hEX S',
            'price' => 200000,
            'quantity' => 10,
            'category' => $category->categories_name,
            'status' => 'active',
        ]);

        $darZone = DeliveryZone::where('region', 'Dar es Salaam')->firstOrFail();

        Cart::create(['user_id' => $customer->id, 'product_id' => $router->id, 'quantity' => 1]);

        $this->actingAs($customer)->post(route('customer.orders.store'), [
            'first_name' => 'Neema',
            'last_name' => 'Mushi',
            'email' => 'neema@example.com',
            'phone' => '+255740100200',
            'city' => 'Dar es Salaam',
            'state' => 'Dar es Salaam',
            'address' => 'Msasani',
            'delivery_zone_id' => $darZone->id,
            'delivery_fee' => 0, // Attempted client tamper ignored by server
            'notification_method' => 'email',
            'payment_method' => Payment::METHOD_COD,
        ])->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertEquals($darZone->id, $order->delivery_zone_id);
        $this->assertEquals(25000.0, (float) $order->delivery_fee);
        $this->assertEquals(225000.0, (float) $order->total_amount);
        $this->assertNotNull($order->estimated_delivery_date);
    }

    public function test_courier_assignment_pod_delivery_confirmation_and_returns(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $courier = User::factory()->create(['role' => 'courier', 'full_name' => 'Musa Driver']);
        $customer = User::factory()->create(['role' => 'customer']);
        $intruder = User::factory()->create(['role' => 'customer']);

        $category = Category::create(['categories_name' => 'CCTV Cameras', 'status' => 'active']);
        $cam = Product::create([
            'name' => 'Hikvision 4MP Turret',
            'price' => 180000,
            'quantity' => 8,
            'sales_count' => 1,
            'category' => $category->categories_name,
            'status' => 'active',
        ]);

        $order = Order::create([
            'tracking_id' => 'TRK-DEL-001',
            'user_id' => $customer->id,
            'first_name' => 'Juma',
            'last_name' => 'Hassan',
            'email' => 'juma@example.com',
            'phone' => '+255755999000',
            'city' => 'Arusha',
            'state' => 'Arusha',
            'address' => 'Njiro Block C',
            'order_status' => Order::STATUS_PROCESSING,
            'order_date' => now(),
            'subtotal_amount' => 180000,
            'discount_amount' => 0,
            'delivery_fee' => 10000,
            'total_amount' => 190000,
            'notification_method' => 'email',
            'payment_method' => Payment::METHOD_MOBILE_MONEY,
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);

        $order->items()->create([
            'product_id' => $cam->id,
            'quantity' => 1,
            'price' => 180000,
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'transaction_reference' => 'PAY-20261215-DEL01',
            'provider' => Payment::METHOD_MOBILE_MONEY,
            'amount' => 190000,
            'currency' => 'TZS',
            'status' => Payment::STATUS_PAID,
            'paid_at' => now(),
        ]);

        // Admin assigns courier -> logged in status histories
        $this->actingAs($admin)->post(route('admin.orders.assign-courier', $order), [
            'courier_id' => $courier->id,
        ])->assertRedirect();

        $this->assertEquals($courier->id, $order->fresh()->courier_id);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'notes' => "Courier assigned: {$courier->full_name} ({$courier->phone})",
        ]);

        // Courier ships and delivers with POD details
        $this->actingAs($courier)->put(route('courier.orders.update-status', $order), [
            'status' => Order::STATUS_SHIPPED,
            'notes' => 'Dispatched on Arusha van',
        ])->assertRedirect();

        $this->actingAs($courier)->put(route('courier.orders.update-status', $order), [
            'status' => Order::STATUS_DELIVERED,
            'recipient_name' => 'Juma Hassan',
            'proof_of_delivery_note' => 'Signed at security gate',
        ])->assertRedirect();

        $order->refresh();
        $this->assertEquals(Order::STATUS_DELIVERED, $order->order_status);
        $this->assertEquals('Juma Hassan', $order->recipient_name);
        $this->assertNotNull($order->delivered_at);

        // Intruder blocked from confirming delivery
        $this->actingAs($intruder)
            ->post(route('customer.orders.confirm-delivery', $order))
            ->assertStatus(403);

        // Customer confirms delivery
        $this->actingAs($customer)
            ->post(route('customer.orders.confirm-delivery', $order), ['proof_of_delivery_note' => 'Received in good condition'])
            ->assertRedirect();

        $order->refresh();
        $this->assertEquals(Order::STATUS_COMPLETED, $order->order_status);
        $this->assertNotNull($order->delivery_confirmed_at);

        // Customer requests return & admin processes refund with restock
        $this->actingAs($customer)->post(route('customer.orders.returns.store', $order), [
            'resolution_type' => 'refund',
            'reason' => 'Camera lens DOA',
            'requested_amount' => 190000,
        ])->assertRedirect();

        $orderReturn = OrderReturn::firstOrFail();
        $this->assertEquals(OrderReturn::STATUS_REQUESTED, $orderReturn->status);

        $this->actingAs($admin)->put(route('admin.returns.update', $orderReturn), [
            'status' => OrderReturn::STATUS_REFUNDED,
            'approved_refund_amount' => 190000,
            'admin_notes' => 'Verified defect and refunded',
            'restock_items' => 1,
        ])->assertRedirect();

        $this->assertEquals(OrderReturn::STATUS_REFUNDED, $orderReturn->fresh()->status);
        $this->assertEquals(Payment::STATUS_REFUNDED, $payment->fresh()->status);
        $this->assertEquals(9, $cam->fresh()->quantity);
    }

    public function test_customer_can_cancel_pending_order_and_restore_inventory(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $intruder = User::factory()->create(['role' => 'customer']);
        $category = Category::create(['categories_name' => 'Laptops', 'status' => 'active']);
        $laptop = Product::create([
            'name' => 'Dell Latitude 5430',
            'price' => 1200000,
            'quantity' => 5,
            'category' => $category->categories_name,
            'status' => 'active',
        ]);

        Cart::create(['user_id' => $customer->id, 'product_id' => $laptop->id, 'quantity' => 2]);

        $this->actingAs($customer)->post(route('customer.orders.store'), [
            'first_name' => 'Ali',
            'last_name' => 'Said',
            'email' => 'ali@example.com',
            'phone' => '+255713000111',
            'city' => 'Arusha',
            'state' => 'Arusha',
            'address' => 'Kaloleni',
            'notification_method' => 'email',
            'payment_method' => Payment::METHOD_MOBILE_MONEY,
        ])->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertEquals(3, $laptop->fresh()->quantity);

        // IDOR check
        $this->actingAs($intruder)
            ->post(route('customer.orders.cancel', $order))
            ->assertStatus(403);

        // Customer cancels pending order -> stock restored
        $this->actingAs($customer)
            ->post(route('customer.orders.cancel', $order), ['cancellation_reason' => 'Changed configuration'])
            ->assertRedirect();

        $order->refresh();
        $this->assertEquals(Order::STATUS_CANCELLED, $order->order_status);
        $this->assertNotNull($order->cancelled_at);
        $this->assertEquals(5, $laptop->fresh()->quantity);
        $this->assertEquals(Payment::STATUS_CANCELLED, $order->latestPayment->status);
    }
}
