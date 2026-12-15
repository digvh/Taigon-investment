<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase13SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_slug_urls_structured_data_breadcrumbs_and_canonical_headers(): void
    {
        $category = Category::create([
            'categories_name' => 'Laptops - Lenovo',
            'description' => 'Business Lenovo ThinkPad laptops in Arusha',
            'status' => 'active',
        ]);

        $product = Product::create([
            'name' => 'Lenovo ThinkPad T14s Gen 4',
            'brand' => 'Lenovo',
            'sku' => 'LNV-T14S-G4',
            'description' => '14-inch business ultrabook with Intel Core i7.',
            'price' => 2350000,
            'quantity' => 6,
            'category' => $category->categories_name,
            'status' => 'active',
        ]);

        $this->assertEquals('lenovo-thinkpad-t14s-gen-4', $product->slug);

        $expectedUrl = route('products.show', $product);
        $this->assertStringContainsString('/products/lenovo-thinkpad-t14s-gen-4', $expectedUrl);

        $response = $this->get($expectedUrl);
        $response->assertStatus(200)
            ->assertSee('<link rel="canonical" href="' . $expectedUrl . '">', false)
            ->assertSee('property="og:type" content="product"', false)
            ->assertSee('"@type":"Product"', false)
            ->assertSee('"priceCurrency":"TZS"', false)
            ->assertSee('"price":"2350000.00"', false)
            ->assertSee('https://schema.org/InStock', false)
            ->assertSee('"@type":"BreadcrumbList"', false);

        // Numeric ID URL still resolves cleanly too
        $this->get('/products/' . $product->id)->assertStatus(200);
    }

    public function test_category_page_and_xml_sitemap(): void
    {
        $category = Category::create([
            'categories_name' => 'Network Equipment',
            'description' => 'Routers, switches, and access points in Tanzania',
            'status' => 'active',
        ]);

        $router = Product::create([
            'name' => 'MikroTik RB5009',
            'brand' => 'MikroTik',
            'price' => 450000,
            'quantity' => 0,
            'category' => $category->categories_name,
            'status' => 'active',
        ]);

        // Out-of-stock product accurately reports OutOfStock in JSON-LD
        $this->get(route('products.show', $router))
            ->assertStatus(200)
            ->assertSee('https://schema.org/OutOfStock', false);

        // Search-friendly category route
        $catUrl = route('products.category', $category->seo_slug);
        $this->assertStringEndsWith('/category/network-equipment', $catUrl);
        $this->get($catUrl)
            ->assertStatus(200)
            ->assertSee('<link rel="canonical" href="' . $catUrl . '">', false)
            ->assertSee('MikroTik RB5009');

        // XML Sitemap includes active category and product URLs
        $sitemap = $this->get(route('sitemap'));
        $sitemap->assertStatus(200);
        $this->assertStringContainsString('application/xml', $sitemap->headers->get('Content-Type'));
        $sitemap->assertSee(route('products.show', $router), false)
            ->assertSee($catUrl, false)
            ->assertSee('<image:image>', false);

        // Dynamic robots.txt includes absolute Sitemap URL
        $this->get(route('robots'))
            ->assertStatus(200)
            ->assertSee('Sitemap: ' . route('sitemap'), false);

        // Homepage includes LocalBusiness/WebSite JSON-LD, WhatsApp CTA, and product showcase slider
        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('"@type":"ComputerStore"', false)
            ->assertSee('"@type":"SearchAction"', false)
            ->assertSee('tgProductSlider', false)
            ->assertSee('https://wa.me/255740610143', false);
    }
}
