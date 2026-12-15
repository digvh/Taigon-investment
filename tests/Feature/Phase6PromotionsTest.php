<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase6PromotionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_promotions_and_automatic_category_promo_applies_to_product(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['categories_name' => 'Laptops - Dell', 'status' => 'active']);
        $product = Product::create([
            'name' => 'Dell Precision 5570',
            'price' => 2000000,
            'quantity' => 5,
            'category' => $category->categories_name,
            'status' => 'active',
        ]);

        $this->actingAs($admin)->post(route('admin.promotions.store'), [
            'name' => 'Dell Week 10% Off',
            'discount_type' => 'percentage',
            'discount_value' => 10,
            'scope' => 'category',
            'target_category' => $category->categories_name,
            'is_active' => '1',
        ])->assertRedirect(route('admin.promotions.index'));

        $this->assertEquals(1800000.0, $product->fresh()->promotional_price);

        $this->get(route('products.show', $product))
            ->assertStatus(200)
            ->assertSee('Dell Week 10% Off');
    }

    public function test_coupon_enforces_limits_and_server_calculates_order_discount(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $category = Category::create(['categories_name' => 'Network Equipment', 'status' => 'active']);
        $router = Product::create([
            'name' => 'MikroTik RB5009',
            'price' => 500000,
            'quantity' => 10,
            'category' => $category->categories_name,
            'status' => 'active',
        ]);

        $coupon = Promotion::create([
            'name' => 'ISP Launch Coupon',
            'code' => 'ISP50K',
            'discount_type' => Promotion::TYPE_FIXED,
            'discount_value' => 50000,
            'scope' => Promotion::SCOPE_ALL,
            'min_order_amount' => 400000,
            'usage_limit' => 5,
            'per_customer_limit' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($customer)->post(route('cart.add'), [
            'product_id' => $router->id,
            'quantity' => 1,
        ])->assertRedirect(route('cart.index'));

        $this->actingAs($customer)->post(route('cart.coupon.apply'), [
            'coupon_code' => 'isp50k',
        ])->assertRedirect();

        $this->assertEquals('ISP50K', session('applied_coupon_code'));

        // Even if browser posts fake total/discount fields, server computes real amounts
        $this->actingAs($customer)->post(route('customer.orders.store'), [
            'first_name' => 'Asha',
            'last_name' => 'Juma',
            'email' => 'asha@example.com',
            'phone' => '0712345678',
            'city' => 'Arusha',
            'state' => 'Arusha',
            'address' => 'Sakina',
            'notification_method' => 'email',
            'total_amount' => 1,
            'discount_amount' => 499999,
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'user_id' => $customer->id,
            'promotion_id' => $coupon->id,
            'coupon_code' => 'ISP50K',
            'subtotal_amount' => 500000,
            'discount_amount' => 50000,
            'total_amount' => 450000,
        ]);

        $this->assertEquals(1, $coupon->fresh()->used_count);

        // Per-customer limit of 1 prevents second use
        $this->actingAs($customer)->post(route('cart.add'), [
            'product_id' => $router->id,
            'quantity' => 1,
        ]);

        $this->actingAs($customer)->post(route('cart.coupon.apply'), [
            'coupon_code' => 'ISP50K',
        ])->assertSessionHas('error');
    }
}
