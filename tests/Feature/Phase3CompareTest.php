<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase3CompareTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_compare_up_to_four_products_and_remove_them(): void
    {
        $category = Category::create(['categories_name' => 'Laptops - Dell', 'status' => 'active']);
        $products = [];

        for ($i = 1; $i <= 5; $i++) {
            $product = Product::create([
                'name' => "Laptop Model {$i}",
                'price' => 1000000 + ($i * 100000),
                'quantity' => $i,
                'category' => $category->categories_name,
                'brand' => 'Dell',
                'model' => "M{$i}",
                'sku' => "TGN-M{$i}",
                'warranty_months' => 12 * $i,
                'status' => 'active',
            ]);
            $product->specifications()->create([
                'spec_key' => 'ram',
                'spec_label' => 'RAM',
                'spec_value' => ($i * 8) . 'GB',
                'sort_order' => 1,
            ]);
            $products[] = $product;
        }

        for ($i = 0; $i < 4; $i++) {
            $this->postJson(route('compare.add'), ['product_id' => $products[$i]->id])
                ->assertStatus(200)
                ->assertJson(['status' => 'added', 'count' => $i + 1]);
        }

        // 5th product is rejected cleanly
        $this->postJson(route('compare.add'), ['product_id' => $products[4]->id])
            ->assertStatus(422)
            ->assertJson(['status' => 'limit', 'count' => 4]);

        $this->get(route('compare.index'))
            ->assertStatus(200)
            ->assertSee('Laptop Model 1')
            ->assertSee('Laptop Model 4')
            ->assertSee('32GB')
            ->assertSee('48 months')
            ->assertDontSee('Laptop Model 5');

        $this->delete(route('compare.remove', $products[0]))
            ->assertRedirect(route('compare.index'));

        $this->assertNotContains($products[0]->id, session('compare_products', []));
        $this->assertCount(3, session('compare_products', []));

        $this->delete(route('compare.clear'))
            ->assertRedirect(route('compare.index'));

        $this->assertEmpty(session('compare_products', []));
    }
}
