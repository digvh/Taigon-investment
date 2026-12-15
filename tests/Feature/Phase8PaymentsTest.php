<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class Phase8PaymentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_initiates_pending_mobile_money_payment_and_rejects_excessive_cod(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $category = Category::create(['categories_name' => 'Laptops', 'status' => 'active']);
        $laptop = Product::create([
            'name' => 'ThinkPad T14 G4',
            'price' => 2500000,
            'quantity' => 5,
            'category' => $category->categories_name,
            'status' => 'active',
        ]);

        Cart::create([
            'user_id' => $customer->id,
            'product_id' => $laptop->id,
            'quantity' => 1,
        ]);

        // COD over default max_amount (2,000,000) is rejected cleanly
        $this->actingAs($customer)->post(route('customer.orders.store'), [
            'first_name' => 'Asha',
            'last_name' => 'Mwangi',
            'email' => 'asha@example.com',
            'phone' => '+255740000111',
            'city' => 'Arusha',
            'state' => 'Arusha',
            'address' => 'Sokoine Road',
            'notification_method' => 'email',
            'payment_method' => Payment::METHOD_COD,
        ])->assertRedirect();

        $this->assertEquals(0, Order::count());

        // Mobile money initiates order + pending payment (never pre-marked paid)
        $response = $this->actingAs($customer)->post(route('customer.orders.store'), [
            'first_name' => 'Asha',
            'last_name' => 'Mwangi',
            'email' => 'asha@example.com',
            'phone' => '+255740000111',
            'city' => 'Arusha',
            'state' => 'Arusha',
            'address' => 'Sokoine Road',
            'notification_method' => 'email',
            'payment_method' => Payment::METHOD_MOBILE_MONEY,
            'payment_channel' => 'mpesa',
            'payer_phone' => '255740000111',
        ]);

        $payment = Payment::firstOrFail();
        $response->assertRedirect(route('customer.payments.show', $payment));
        $this->assertEquals(Payment::STATUS_PENDING, $payment->status);
        $this->assertEquals('mpesa', $payment->channel);
        $this->assertEquals('pending', $payment->order->payment_status);

        // Verification endpoint does not pretend payment succeeded when gateway unconfigured
        $this->actingAs($customer)
            ->post(route('customer.payments.verify', $payment))
            ->assertRedirect();

        $this->assertEquals(Payment::STATUS_PENDING, $payment->fresh()->status);
    }

    public function test_signed_webhook_verification_duplicate_protection_and_amount_guard(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $order = Order::create([
            'tracking_id' => 'TRK-PAY-001',
            'user_id' => $customer->id,
            'first_name' => 'Juma',
            'last_name' => 'Bakari',
            'email' => 'juma@example.com',
            'phone' => '+255755111222',
            'city' => 'Arusha',
            'state' => 'Arusha',
            'address' => 'Njiro',
            'order_status' => Order::STATUS_PENDING,
            'order_date' => now(),
            'subtotal_amount' => 450000,
            'discount_amount' => 0,
            'total_amount' => 450000,
            'notification_method' => 'email',
            'payment_method' => Payment::METHOD_MOBILE_MONEY,
            'payment_status' => 'pending',
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'user_id' => $customer->id,
            'transaction_reference' => 'PAY-20261215-TEST01',
            'provider' => Payment::METHOD_MOBILE_MONEY,
            'channel' => 'mpesa',
            'amount' => 450000,
            'currency' => 'TZS',
            'status' => Payment::STATUS_PENDING,
        ]);

        // Unconfigured webhook secret -> 503
        Config::set('payments.providers.azampay.webhook_secret', null);
        Config::set('payments.providers.mobile_money.webhook_secret', null);
        $this->postJson(route('webhooks.payments', 'azampay'), [
            'transaction_reference' => $payment->transaction_reference,
            'status' => 'paid',
        ])->assertStatus(503);

        // Configure secret and reject bad signature -> 401
        $secret = 'tz-test-webhook-secret-123';
        Config::set('payments.providers.azampay.webhook_secret', $secret);

        $this->postJson(route('webhooks.payments', 'azampay'), [
            'transaction_reference' => $payment->transaction_reference,
            'status' => 'paid',
        ], ['X-Webhook-Signature' => 'invalid-sig'])->assertStatus(401);

        // Mismatched amount -> 422
        $badPayload = json_encode([
            'event_id' => 'evt-mismatch-1',
            'transaction_reference' => $payment->transaction_reference,
            'status' => 'paid',
            'amount' => 1000,
        ]);
        $badSig = hash_hmac('sha256', $badPayload, $secret);
        $this->call('POST', route('webhooks.payments', 'azampay'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => $badSig,
        ], $badPayload)->assertStatus(422);

        // Valid signed webhook marks payment and order paid
        $goodPayload = json_encode([
            'event_id' => 'evt-paid-1',
            'transaction_reference' => $payment->transaction_reference,
            'provider_reference' => 'AZAM-REF-9988',
            'status' => 'paid',
            'amount' => 450000,
        ]);
        $goodSig = hash_hmac('sha256', $goodPayload, $secret);
        $this->call('POST', route('webhooks.payments', 'azampay'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => 'sha256=' . $goodSig,
        ], $goodPayload)->assertStatus(200);

        $payment->refresh();
        $order->refresh();
        $this->assertEquals(Payment::STATUS_PAID, $payment->status);
        $this->assertEquals('AZAM-REF-9988', $payment->provider_reference);
        $this->assertEquals('paid', $order->payment_status);

        // Duplicate webhook is ignored idempotently
        $this->call('POST', route('webhooks.payments', 'azampay'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => $goodSig,
        ], $goodPayload)->assertStatus(200)->assertJson(['status' => 'duplicate_ignored']);
    }

    public function test_admin_manual_confirmation_refunds_and_idor_protection(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'customer']);
        $intruder = User::factory()->create(['role' => 'customer']);

        $order = Order::create([
            'tracking_id' => 'TRK-PAY-002',
            'user_id' => $owner->id,
            'first_name' => 'Neema',
            'last_name' => 'Kessy',
            'email' => 'neema@example.com',
            'phone' => '+255765333444',
            'city' => 'Moshi',
            'state' => 'Kilimanjaro',
            'address' => 'Kibo Road',
            'order_status' => Order::STATUS_PENDING,
            'order_date' => now(),
            'subtotal_amount' => 300000,
            'discount_amount' => 0,
            'total_amount' => 300000,
            'notification_method' => 'email',
            'payment_method' => Payment::METHOD_BANK_TRANSFER,
            'payment_status' => 'pending',
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'user_id' => $owner->id,
            'transaction_reference' => 'PAY-20261215-TEST02',
            'provider' => Payment::METHOD_BANK_TRANSFER,
            'amount' => 300000,
            'currency' => 'TZS',
            'status' => Payment::STATUS_PENDING,
        ]);

        // Intruder blocked by IDOR checks
        $this->actingAs($intruder)->get(route('customer.payments.show', $payment))->assertStatus(403);
        $this->actingAs($intruder)->get(route('customer.payments.receipt', $payment))->assertStatus(403);
        $this->actingAs($intruder)->post(route('customer.payments.verify', $payment))->assertStatus(403);
        $this->actingAs($intruder)->post(route('customer.payments.initiate', $order), [
            'payment_method' => Payment::METHOD_BANK_TRANSFER,
        ])->assertStatus(403);

        // Admin manually confirms bank transfer and then processes refund
        $this->actingAs($admin)->post(route('admin.payments.confirm', $payment), [
            'provider_reference' => 'CRDB-TX-7788',
        ])->assertRedirect();

        $this->assertEquals(Payment::STATUS_PAID, $payment->fresh()->status);
        $this->assertEquals('paid', $order->fresh()->payment_status);

        // Owner can view receipt
        $this->actingAs($owner)
            ->get(route('customer.payments.receipt', $payment))
            ->assertStatus(200)
            ->assertSee('PAY-20261215-TEST02')
            ->assertSee('CRDB-TX-7788');

        // Admin processes refund
        $this->actingAs($admin)->post(route('admin.payments.refund', $payment), [
            'refund_status' => 'refunded',
            'refunded_amount' => 300000,
            'refund_reason' => 'Stock cancelled at customer request',
        ])->assertRedirect();

        $this->assertEquals(Payment::STATUS_REFUNDED, $payment->fresh()->status);
        $this->assertEquals('refunded', $order->fresh()->payment_status);
    }
}
