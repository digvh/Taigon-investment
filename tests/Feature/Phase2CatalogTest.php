<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductSpecification;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase2CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_specification_templates_return_expected_fields(): void
    {
        $laptopSpecs = ProductSpecification::templatesForCategory('Laptops - Dell');
        $this->assertArrayHasKey('processor', $laptopSpecs);
        $this->assertArrayHasKey('ram', $laptopSpecs);
        $this->assertArrayHasKey('ssd', $laptopSpecs);

        $networkSpecs = ProductSpecification::templatesForCategory('Network Equipment');
        $this->assertArrayHasKey('wifi_standard', $networkSpecs);
        $this->assertArrayHasKey('throughput', $networkSpecs);

        $cctvSpecs = ProductSpecification::templatesForCategory('CCTV Cameras');
        $this->assertArrayHasKey('resolution', $cctvSpecs);
        $this->assertArrayHasKey('night_vision', $cctvSpecs);

        $printerSpecs = ProductSpecification::templatesForCategory('Printers & Scanners');
        $this->assertArrayHasKey('printing_technology', $printerSpecs);
        $this->assertArrayHasKey('paper_sizes', $printerSpecs);
    }

    public function test_technical_specifications_are_searchable_and_filterable(): void
    {
        $category = Category::create(['categories_name' => 'Laptops - Dell', 'status' => 'active']);
        $xps = Product::create([
            'name' => 'Dell XPS 15',
            'price' => 2500000,
            'discount_price' => 2250000,
            'quantity' => 5,
            'category' => $category->categories_name,
            'brand' => 'Dell',
            'model' => 'XPS 15',
            'sku' => 'TGN-XPS15',
            'slug' => 'dell-xps-15',
            'is_featured' => true,
            'status' => 'active',
        ]);
        $xps->specifications()->create([
            'spec_key' => 'ram',
            'spec_label' => 'RAM',
            'spec_value' => '16GB DDR5',
            'sort_order' => 1,
        ]);

        $latitude = Product::create([
            'name' => 'Dell Latitude 5420',
            'price' => 1200000,
            'quantity' => 4,
            'category' => $category->categories_name,
            'brand' => 'Dell',
            'sku' => 'TGN-LAT5420',
            'slug' => 'dell-latitude-5420',
            'status' => 'active',
        ]);
        $latitude->specifications()->create([
            'spec_key' => 'ram',
            'spec_label' => 'RAM',
            'spec_value' => '8GB DDR4',
            'sort_order' => 1,
        ]);

        $this->get('/products?spec[ram]=16GB+DDR5')
            ->assertStatus(200)
            ->assertSee('Dell XPS 15')
            ->assertDontSee('Dell Latitude 5420');

        $this->get('/search?query=TGN-LAT5420')
            ->assertStatus(200)
            ->assertSee('Dell Latitude 5420');

        $this->get('/products?collection=on_sale')
            ->assertStatus(200)
            ->assertSee('Dell XPS 15')
            ->assertDontSee('Dell Latitude 5420');
    }

    public function test_product_detail_records_recently_viewed_and_variant_checkout_updates_sales_count(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $category = Category::create(['categories_name' => 'Laptops - HP', 'status' => 'active']);
        $product = Product::create([
            'name' => 'HP EliteBook 840 G8',
            'price' => 1800000,
            'quantity' => 10,
            'category' => $category->categories_name,
            'brand' => 'HP',
            'sku' => 'TGN-HP840',
            'slug' => 'hp-elitebook-840-g8',
            'status' => 'active',
        ]);
        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'name' => '16GB RAM / 512GB SSD',
            'sku' => 'TGN-HP840-16',
            'price' => 1950000,
            'stock_quantity' => 4,
            'is_active' => true,
        ]);

        $this->get('/products/' . $product->slug)
            ->assertStatus(200)
            ->assertSee('16GB RAM / 512GB SSD');

        $this->assertContains($product->id, session('recently_viewed_products', []));

        $this->actingAs($user)->post(route('cart.add'), [
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'quantity' => 2,
        ])->assertRedirect(route('cart.index'));

        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'quantity' => 2,
        ]);

        $this->actingAs($user)->post(route('customer.orders.store'), [
            'first_name' => 'Dickson',
            'last_name' => 'Test',
            'email' => 'dickson@example.com',
            'phone' => '0712345678',
            'city' => 'Arusha',
            'state' => 'Arusha',
            'address' => 'Sokoine Road',
            'notification_method' => 'email',
        ])->assertRedirect();

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'variant_name' => '16GB RAM / 512GB SSD',
            'quantity' => 2,
            'price' => 1950000,
        ]);
        $this->assertDatabaseHas('product_variants', [
            'id' => $variant->id,
            'stock_quantity' => 2,
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'quantity' => 8,
            'sales_count' => 2,
        ]);
    }
}
