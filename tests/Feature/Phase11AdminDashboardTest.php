<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase11AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_uses_real_database_metrics_and_date_filters(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer', 'full_name' => 'Zainab Ali']);

        $cat = Category::create(['categories_name' => 'Laptops', 'status' => 'active']);
        $laptop = Product::create([
            'name' => 'HP ProBook 450 G9',
            'price' => 1500000,
            'quantity' => 3, // Low stock
            'category' => $cat->categories_name,
            'status' => 'active',
        ]);
        Product::create([
            'name' => 'APC Smart-UPS 1500VA',
            'price' => 650000,
            'quantity' => 0, // Out of stock
            'category' => $cat->categories_name,
            'status' => 'active',
        ]);

        $orderToday = Order::create([
            'tracking_id' => 'TRK-DASH-001',
            'user_id' => $customer->id,
            'first_name' => 'Zainab',
            'last_name' => 'Ali',
            'email' => 'zainab@example.com',
            'phone' => '+255740111999',
            'city' => 'Arusha',
            'state' => 'Arusha',
            'address' => 'Sokoine',
            'order_status' => Order::STATUS_COMPLETED,
            'order_date' => now(),
            'subtotal_amount' => 1500000,
            'discount_amount' => 0,
            'delivery_fee' => 10000,
            'total_amount' => 1510000,
            'notification_method' => 'email',
            'payment_method' => Payment::METHOD_MOBILE_MONEY,
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);

        $orderToday->items()->create([
            'product_id' => $laptop->id,
            'quantity' => 1,
            'price' => 1500000,
        ]);

        Payment::create([
            'order_id' => $orderToday->id,
            'user_id' => $customer->id,
            'transaction_reference' => 'PAY-20261215-DASH1',
            'provider' => Payment::METHOD_MOBILE_MONEY,
            'amount' => 1510000,
            'currency' => 'TZS',
            'status' => Payment::STATUS_PAID,
            'paid_at' => now(),
        ]);

        Quotation::create([
            'reference_number' => 'RFQ-DASH-001',
            'access_token' => 'tok-dash-1',
            'organization_name' => 'Meru Hospital',
            'organization_type' => 'hospital',
            'contact_name' => 'Dr. Juma',
            'email' => 'it@meruhosp.tz',
            'phone' => '+255755000111',
            'status' => Quotation::STATUS_PENDING,
        ]);

        ServiceRequest::create([
            'reference_number' => 'SRV-DASH-001',
            'access_token' => 'srv-tok-1',
            'customer_name' => 'Zainab Ali',
            'email' => 'zainab@example.com',
            'phone' => '+255740111999',
            'device_type' => 'Printer',
            'issue_description' => 'Paper jam sensor error',
            'service_type' => 'repair',
            'service_category' => 'printer_repair',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertStatus(200)
            ->assertSee('1,510,000')
            ->assertSee('HP ProBook 450 G9')
            ->assertSee('APC Smart-UPS 1500VA')
            ->assertSee('Zainab Ali');

        // Future date filter isolates 0 orders for that window
        $future = now()->addDays(10)->format('Y-m-d');
        $filtered = $this->actingAs($admin)->get(route('admin.dashboard', [
            'start_date' => $future,
            'end_date' => $future,
        ]));
        $filtered->assertStatus(200)->assertSee('No sales recorded in this period.');
    }

    public function test_admin_can_export_csv_reports_across_modules(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);

        Order::create([
            'tracking_id' => 'TRK-CSV-001',
            'user_id' => $customer->id,
            'first_name' => 'Musa',
            'last_name' => 'Kileo',
            'email' => 'musa@example.com',
            'phone' => '+255712111222',
            'city' => 'Arusha',
            'state' => 'Arusha',
            'address' => '=1+1', // Formula injection test
            'order_status' => Order::STATUS_PENDING,
            'order_date' => now(),
            'subtotal_amount' => 100000,
            'discount_amount' => 0,
            'delivery_fee' => 0,
            'total_amount' => 100000,
            'notification_method' => 'email',
            'payment_method' => Payment::METHOD_COD,
            'payment_status' => 'pending',
        ]);

        $csv = $this->actingAs($admin)->post(route('admin.reports.export'), [
            'type' => 'orders',
        ]);

        $csv->assertStatus(200);
        $this->assertStringContainsString('text/csv', $csv->headers->get('Content-Type'));
        $content = $csv->streamedContent();
        $this->assertStringContainsString('TRK-CSV-001', $content);

        // Also test products & payments exports respond cleanly
        $this->actingAs($admin)->post(route('admin.reports.export'), ['type' => 'products'])->assertStatus(200);
        $this->actingAs($admin)->post(route('admin.reports.export'), ['type' => 'payments'])->assertStatus(200);
        $this->actingAs($admin)->post(route('admin.reports.export'), ['type' => 'quotations'])->assertStatus(200);
        $this->actingAs($admin)->post(route('admin.reports.export'), ['type' => 'services'])->assertStatus(200);
    }
}
