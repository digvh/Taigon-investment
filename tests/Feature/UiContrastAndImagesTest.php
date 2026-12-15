<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UiContrastAndImagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_cart_contact_about_and_track_use_dark_glass_contrast_and_product_hq_images_resolve(): void
    {
        $this->get(route('cart.index'))
            ->assertStatus(200)
            ->assertDontSee('background: white;', false);

        $this->get(route('contact'))
            ->assertStatus(200)
            ->assertDontSee('.contact-form-card {' . "\n" . '        background: white;', false);

        $this->get(route('about'))
            ->assertStatus(200)
            ->assertDontSee('.stat-card {' . "\n" . '        background: white;', false);

        $this->get(route('orders.track'))->assertStatus(200);
        $this->get(route('terms'))->assertStatus(200);

        $cat = Category::create(['categories_name' => 'Laptops - Dell', 'status' => 'active']);
        $product = Product::create([
            'name' => 'Dell XPS 15',
            'price' => 2500000,
            'quantity' => 5,
            'category' => $cat->categories_name,
            'image' => 'images/products/laptop-dell.jpg',
            'status' => 'active',
        ]);

        $this->assertTrue(file_exists(public_path('images/products/laptop-dell.jpg')));
        $this->assertStringEndsWith('/images/products/laptop-dell.jpg', $product->image_url);

        $this->get(route('products.index'))->assertStatus(200)->assertSee('Dell XPS 15');
        $this->get(route('products.index', ['search' => ['malformed'], 'spec' => ['ram' => ['nested']]]))->assertStatus(200);
        $this->get(route('products.category', $cat->seo_slug))->assertStatus(200)->assertSee('Dell XPS 15');
        $this->get(route('sitemap'))->assertStatus(200);
    }
}
