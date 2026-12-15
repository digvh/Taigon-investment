<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase7QuotationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_b2b_rfq_lifecycle_from_request_to_order_conversion(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $buyer = User::factory()->create(['role' => 'customer']);
        $intruder = User::factory()->create(['role' => 'customer']);

        $category = Category::create(['categories_name' => 'Network Equipment', 'status' => 'active']);
        $ap = Product::create([
            'name' => 'Ubiquiti UniFi AP AC Pro',
            'price' => 280000,
            'quantity' => 50,
            'category' => $category->categories_name,
            'status' => 'active',
        ]);
        $switch = Product::create([
            'name' => 'TP-Link 24-Port Switch',
            'price' => 250000,
            'quantity' => 20,
            'category' => $category->categories_name,
            'status' => 'active',
        ]);

        // Bulk order form loads
        $this->get(route('bulk-orders.create'))->assertStatus(200);

        // Business customer submits multi-product bulk RFQ
        $this->actingAs($buyer)->post(route('quotations.store'), [
            'is_bulk_order' => 1,
            'organization_name' => 'Kilimanjaro Grand Hotel',
            'organization_type' => 'hotel',
            'contact_name' => 'Grace Lema',
            'email' => 'procurement@kilihotel.co.tz',
            'phone' => '+255740111222',
            'city' => 'Arusha',
            'region' => 'Arusha',
            'delivery_address' => 'Njiro Road',
            'special_requirements' => 'Include ceiling mounting brackets.',
            'items' => [
                ['product_id' => $ap->id, 'quantity' => 10],
                ['product_id' => $switch->id, 'quantity' => 2],
            ],
        ])->assertRedirect();

        $quotation = Quotation::with('items')->firstOrFail();
        $this->assertTrue($quotation->is_bulk_order);
        $this->assertStringStartsWith('RFQ-', $quotation->reference_number);
        $this->assertCount(2, $quotation->items);

        // IDOR protection: intruder cannot view or accept
        $this->actingAs($intruder)
            ->get(route('quotations.show', $quotation))
            ->assertStatus(403);

        // Admin sets custom prices, discount, expiry, terms, and sends quote
        $itemPayload = [];
        foreach ($quotation->items as $item) {
            $itemPayload[$item->id] = [
                'quantity' => $item->quantity,
                'quoted_unit_price' => $item->product_id === $ap->id ? 260000 : 230000,
            ];
        }

        $this->actingAs($admin)->put(route('admin.quotations.update', $quotation), [
            'items' => $itemPayload,
            'discount_amount' => 60000,
            'valid_until' => now()->addDays(14)->format('Y-m-d'),
            'terms_conditions' => 'Net 7 days upon LPO.',
            'send_to_customer' => 1,
        ])->assertRedirect();

        $quotation->refresh();
        $this->assertEquals(Quotation::STATUS_QUOTED, $quotation->status);
        // (10 * 260,000) + (2 * 230,000) = 3,060,000 - 60,000 = 3,000,000
        $this->assertEquals(3000000.0, (float) $quotation->total_amount);

        // Customer downloads PDF quotation view & accepts
        $this->actingAs($buyer)
            ->get(route('quotations.pdf', $quotation))
            ->assertStatus(200)
            ->assertSee($quotation->reference_number)
            ->assertSee('Kilimanjaro Grand Hotel');

        $this->actingAs($buyer)
            ->post(route('quotations.accept', $quotation))
            ->assertRedirect();

        $this->assertEquals(Quotation::STATUS_ACCEPTED, $quotation->fresh()->status);

        // Admin converts accepted quotation to an order
        $this->actingAs($admin)
            ->post(route('admin.quotations.convert', $quotation))
            ->assertRedirect();

        $quotation->refresh();
        $this->assertEquals(Quotation::STATUS_CONVERTED, $quotation->status);
        $this->assertNotNull($quotation->converted_order_id);

        $this->assertDatabaseHas('orders', [
            'id' => $quotation->converted_order_id,
            'total_amount' => 3000000,
            'discount_amount' => 60000,
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $ap->id,
            'quantity' => 40,
            'sales_count' => 10,
        ]);

        // Duplicate conversion blocked
        $this->actingAs($admin)
            ->post(route('admin.quotations.convert', $quotation))
            ->assertSessionHas('error');
    }
}
