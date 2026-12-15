<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\ProductSpecification;
use App\Models\Quotation;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class Phase15EndToEndJourneysTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_15_end_to_end_ecommerce_and_service_journeys(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $courier = User::factory()->create(['role' => 'courier', 'full_name' => 'Juma Courier', 'is_active' => true]);

        $catLaptops = Category::create([
            'categories_name' => 'Laptops - Dell',
            'description' => 'Dell Business Laptops in Arusha',
            'status' => 'active',
        ]);
        $catNetwork = Category::create([
            'categories_name' => 'Network Equipment',
            'description' => 'Routers & Enterprise Switches',
            'status' => 'active',
        ]);

        $dell = Product::create([
            'name' => 'Dell Latitude 5440',
            'brand' => 'Dell',
            'model' => 'Latitude 5440',
            'sku' => 'DLL-5440-E2E',
            'description' => 'Intel Core i7 13th Gen, 16GB RAM, 512GB SSD business laptop.',
            'price' => 1850000,
            'quantity' => 10,
            'category' => $catLaptops->categories_name,
            'status' => 'active',
            'is_featured' => true,
        ]);
        ProductSpecification::create([
            'product_id' => $dell->id,
            'spec_key' => 'ram',
            'spec_label' => 'RAM',
            'spec_value' => '16GB DDR4',
            'sort_order' => 1,
        ]);

        $router = Product::create([
            'name' => 'TP-Link Archer AX55',
            'brand' => 'TP-Link',
            'model' => 'AX55',
            'sku' => 'TPL-AX55-E2E',
            'description' => 'Dual-band Wi-Fi 6 Gigabit Router.',
            'price' => 240000,
            'quantity' => 15,
            'category' => $catNetwork->categories_name,
            'status' => 'active',
        ]);

        // 1. Visitor browses products & category page
        $this->get(route('home'))->assertStatus(200);
        $this->get(route('products.index'))->assertStatus(200)->assertSee('Dell Latitude 5440');
        $this->get(route('products.category', $catLaptops->seo_slug))->assertStatus(200)->assertSee('Dell Latitude 5440');
        $this->get(route('products.show', $dell))->assertStatus(200)->assertSee('16GB DDR4');

        // 2. Customer registers, admin activates, customer logs in
        $this->post(route('register'), [
            'full_name' => 'Rehema Ngowi',
            'email' => 'rehema@arushatech.co.tz',
            'username' => 'rehema_e2e',
            'phone' => '740610143',
            'address' => 'Njiro, Arusha',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
            'terms' => '1',
        ])->assertRedirect(route('login'));

        $customer = User::where('username', 'rehema_e2e')->firstOrFail();
        $this->assertFalse((bool) $customer->is_active);

        $this->actingAs($admin)->put(route('admin.users.activate', $customer))->assertRedirect();
        $this->assertTrue((bool) $customer->fresh()->is_active);

        auth()->logout();
        $this->post(route('login'), [
            'username' => 'rehema_e2e',
            'password' => 'StrongPass123!',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($customer);

        // 3. Customer searches and filters products
        $this->actingAs($customer)->get(route('products.search', ['query' => 'Latitude']))
            ->assertStatus(200)
            ->assertSee('Dell Latitude 5440');
        $this->actingAs($customer)->get(route('products.index', [
            'brand' => 'Dell',
            'spec' => ['ram' => '16GB DDR4'],
        ]))->assertStatus(200)->assertSee('Dell Latitude 5440');

        // 4. Customer compares products
        $this->actingAs($customer)->post(route('compare.add'), ['product_id' => $dell->id]);
        $this->actingAs($customer)->post(route('compare.add'), ['product_id' => $router->id]);
        $this->actingAs($customer)->get(route('compare.index'))
            ->assertStatus(200)
            ->assertSee('Dell Latitude 5440')
            ->assertSee('TP-Link Archer AX55');

        // 5. Customer adds product to wishlist & 6. moves/adds to cart
        $this->actingAs($customer)->post(route('wishlist.add'), ['product_id' => $router->id]);
        $this->actingAs($customer)->get(route('wishlist.index'))->assertStatus(200)->assertSee('TP-Link Archer AX55');
        $this->actingAs($customer)->post(route('wishlist.move-to-cart', $router))->assertRedirect(route('cart.index'));
        $this->actingAs($customer)->post(route('cart.add'), ['product_id' => $dell->id, 'quantity' => 1])->assertRedirect(route('cart.index'));

        // 7. Customer completes checkout (Arusha Greater Zone = TShs 10,000 fee)
        $arushaGreater = DeliveryZone::where('fee', 10000)->first();
        $this->actingAs($customer)->get(route('customer.orders.create'))->assertStatus(200);

        $checkoutResp = $this->actingAs($customer)->post(route('customer.orders.store'), [
            'first_name' => 'Rehema',
            'last_name' => 'Ngowi',
            'email' => 'rehema@arushatech.co.tz',
            'phone' => '+255740610143',
            'city' => 'Njiro',
            'state' => 'Arusha',
            'address' => 'Njiro Block D',
            'delivery_zone_id' => $arushaGreater?->id,
            'notification_method' => 'email',
            'payment_method' => Payment::METHOD_MOBILE_MONEY,
            'payment_channel' => 'mpesa',
            'payer_phone' => '255740610143',
        ]);

        $order = Order::firstOrFail();
        $payment = Payment::firstOrFail();
        $checkoutResp->assertRedirect(route('customer.payments.show', $payment));
        $this->assertEquals(Payment::STATUS_PENDING, $payment->status);

        // 8. Payment is verified correctly when a provider webhook secret is configured
        $secret = 'e2e-azampay-secret';
        Config::set('payments.providers.azampay.webhook_secret', $secret);
        $webhookBody = json_encode([
            'event_id' => 'evt-e2e-paid-1',
            'transaction_reference' => $payment->transaction_reference,
            'provider_reference' => 'MPESA-E2E-8899',
            'status' => 'paid',
            'amount' => (float) $payment->amount,
        ]);
        $signature = hash_hmac('sha256', $webhookBody, $secret);

        $this->call('POST', route('webhooks.payments', 'azampay'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => 'sha256=' . $signature,
        ], $webhookBody)->assertStatus(200);

        $this->assertEquals('paid', $order->fresh()->payment_status);

        // 9. Customer tracks the order
        $this->post(route('orders.track.post'), [
            'tracking_id' => $order->tracking_id,
            'email' => 'rehema@arushatech.co.tz',
        ])->assertStatus(200)->assertSee($order->tracking_id);

        // 10. Administrator manages the order (Processing + Courier Assignment)
        $this->actingAs($admin)->put(route('admin.orders.update-status', $order), [
            'status' => Order::STATUS_PROCESSING,
            'notes' => 'Packed with warranty card',
            'send_notification' => 1,
        ])->assertRedirect();

        $this->actingAs($admin)->post(route('admin.orders.assign-courier', $order), [
            'courier_id' => $courier->id,
        ])->assertRedirect();

        // 11. Courier updates delivery (Shipped -> Delivered with POD) & customer confirms receipt
        $this->actingAs($courier)->put(route('courier.orders.update-status', $order), [
            'status' => Order::STATUS_SHIPPED,
        ])->assertRedirect();

        $this->actingAs($courier)->put(route('courier.orders.update-status', $order), [
            'status' => Order::STATUS_DELIVERED,
            'recipient_name' => 'Rehema Ngowi',
            'proof_of_delivery_note' => 'Delivered at Njiro Block D',
        ])->assertRedirect();

        $this->actingAs($customer)->post(route('customer.orders.confirm-delivery', $order))->assertRedirect();
        $this->assertEquals(Order::STATUS_COMPLETED, $order->fresh()->order_status);

        // 12. Customer submits a verified review
        $this->actingAs($customer)->post(route('reviews.store', $dell), [
            'rating' => 5,
            'title' => 'Reliable laptop',
            'comment' => 'Fast delivery in Arusha and genuine Dell unit.',
        ])->assertRedirect();

        $this->assertDatabaseHas('product_reviews', [
            'product_id' => $dell->id,
            'user_id' => $customer->id,
            'rating' => 5,
            'is_verified_purchase' => true,
        ]);

        // 13. Business customer requests a quotation
        $this->actingAs($customer)->post(route('quotations.store'), [
            'organization_name' => 'Arusha Technical Hub',
            'organization_type' => 'office',
            'contact_name' => 'Rehema Ngowi',
            'email' => 'rehema@arushatech.co.tz',
            'phone' => '+255740610143',
            'city' => 'Arusha',
            'region' => 'Arusha',
            'items' => [
                ['product_id' => $dell->id, 'quantity' => 4],
            ],
        ])->assertRedirect();

        $quotation = Quotation::with('items')->firstOrFail();

        // 14. Administrator generates/sends quotation & customer views printable PDF quote
        $qItem = $quotation->items->first();
        $this->actingAs($admin)->put(route('admin.quotations.update', $quotation), [
            'items' => [
                $qItem->id => ['quantity' => 4, 'quoted_unit_price' => 1750000],
            ],
            'discount_amount' => 100000,
            'valid_until' => now()->addDays(10)->format('Y-m-d'),
            'terms_conditions' => '1 year manufacturer warranty.',
            'send_to_customer' => 1,
        ])->assertRedirect();

        $this->assertEquals(Quotation::STATUS_QUOTED, $quotation->fresh()->status);
        $this->actingAs($customer)->get(route('quotations.pdf', $quotation))->assertStatus(200);

        // 15. Customer books an IT service & tracks it
        $this->actingAs($customer)->post(route('services.store'), [
            'customer_name' => 'Rehema Ngowi',
            'email' => 'rehema@arushatech.co.tz',
            'phone' => '+255740610143',
            'location' => 'Njiro, Arusha',
            'service_category' => 'network_installation',
            'device_type' => 'Office Wi-Fi & Router Setup',
            'issue_description' => 'Install TP-Link Archer AX55 and configure guest VLAN.',
            'preferred_date' => now()->addDays(2)->format('Y-m-d'),
            'preferred_time' => 'Morning (09:00 - 12:00)',
        ])->assertRedirect();

        $serviceRequest = ServiceRequest::firstOrFail();
        $this->post(route('services.lookup'), [
            'reference_number' => $serviceRequest->reference_number,
            'email' => 'rehema@arushatech.co.tz',
        ])->assertRedirect(route('services.show', [
            'serviceRequest' => $serviceRequest->id,
            'token' => $serviceRequest->access_token,
        ]));
    }
}
