<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase5ReviewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_verified_delivered_purchasers_can_review_and_duplicates_are_blocked(): void
    {
        $nonBuyer = User::factory()->create(['role' => 'customer']);
        $pendingBuyer = User::factory()->create(['role' => 'customer']);
        $verifiedBuyer = User::factory()->create(['role' => 'customer']);
        $category = Category::create(['categories_name' => 'CCTV Cameras', 'status' => 'active']);
        $product = Product::create([
            'name' => 'Hikvision 8MP Camera',
            'price' => 320000,
            'quantity' => 10,
            'category' => $category->categories_name,
            'status' => 'active',
        ]);

        // Non-buyer blocked
        $this->actingAs($nonBuyer)
            ->postJson(route('reviews.store', $product), [
                'rating' => 5,
                'comment' => 'Great camera!',
            ])
            ->assertStatus(403);

        // Pending order buyer blocked
        $pendingOrder = Order::create([
            'tracking_id' => 'TGN-REV1',
            'user_id' => $pendingBuyer->id,
            'first_name' => 'P',
            'last_name' => 'B',
            'email' => 'p@example.com',
            'phone' => '0711111111',
            'city' => 'Arusha',
            'state' => 'Arusha',
            'address' => 'Street 1',
            'order_status' => Order::STATUS_PENDING,
            'total_amount' => 320000,
        ]);
        OrderItem::create([
            'order_id' => $pendingOrder->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 320000,
        ]);

        $this->actingAs($pendingBuyer)
            ->postJson(route('reviews.store', $product), [
                'rating' => 5,
                'comment' => 'Still pending delivery!',
            ])
            ->assertStatus(403);

        // Delivered order buyer succeeds
        $deliveredOrder = Order::create([
            'tracking_id' => 'TGN-REV2',
            'user_id' => $verifiedBuyer->id,
            'first_name' => 'V',
            'last_name' => 'B',
            'email' => 'v@example.com',
            'phone' => '0722222222',
            'city' => 'Arusha',
            'state' => 'Arusha',
            'address' => 'Street 2',
            'order_status' => Order::STATUS_DELIVERED,
            'total_amount' => 320000,
        ]);
        OrderItem::create([
            'order_id' => $deliveredOrder->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 320000,
        ]);

        $this->actingAs($verifiedBuyer)
            ->post(route('reviews.store', $product), [
                'rating' => 5,
                'title' => 'Crystal Clear Night Vision',
                'comment' => 'Works perfectly in our Arusha office compound.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('product_reviews', [
            'product_id' => $product->id,
            'user_id' => $verifiedBuyer->id,
            'order_id' => $deliveredOrder->id,
            'rating' => 5,
            'is_verified_purchase' => true,
            'status' => ProductReview::STATUS_APPROVED,
        ]);

        // Duplicate review for same purchase is blocked
        $this->actingAs($verifiedBuyer)
            ->postJson(route('reviews.store', $product), [
                'rating' => 4,
                'comment' => 'Trying to review twice.',
            ])
            ->assertStatus(403);

        // Average rating calculation
        $summary = $product->fresh()->rating_summary;
        $this->assertEquals(5.0, $summary['average']);
        $this->assertEquals(1, $summary['count']);
    }

    public function test_reviews_can_be_reported_and_moderated_by_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $buyer = User::factory()->create(['role' => 'customer']);
        $reporter = User::factory()->create(['role' => 'customer']);
        $category = Category::create(['categories_name' => 'Network Equipment', 'status' => 'active']);
        $product = Product::create([
            'name' => 'UniFi AC Pro',
            'price' => 280000,
            'quantity' => 5,
            'category' => $category->categories_name,
            'status' => 'active',
        ]);
        $order = Order::create([
            'tracking_id' => 'TGN-REV3',
            'user_id' => $buyer->id,
            'first_name' => 'B',
            'last_name' => 'U',
            'email' => 'b@example.com',
            'phone' => '0733333333',
            'city' => 'Arusha',
            'state' => 'Arusha',
            'address' => 'Street 3',
            'order_status' => Order::STATUS_COMPLETED,
            'total_amount' => 280000,
        ]);
        $review = ProductReview::create([
            'product_id' => $product->id,
            'user_id' => $buyer->id,
            'order_id' => $order->id,
            'rating' => 2,
            'comment' => 'Questionable comment',
            'status' => ProductReview::STATUS_APPROVED,
        ]);

        $this->actingAs($reporter)
            ->post(route('reviews.report', $review), ['reason' => 'Spam or misleading'])
            ->assertRedirect();

        $this->assertDatabaseHas('product_reviews', [
            'id' => $review->id,
            'report_count' => 1,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reviews.index', ['filter' => 'reported']))
            ->assertStatus(200)
            ->assertSee('Questionable comment');

        $this->actingAs($admin)
            ->put(route('admin.reviews.moderate', $review), ['status' => 'rejected'])
            ->assertRedirect();

        $this->assertDatabaseHas('product_reviews', [
            'id' => $review->id,
            'status' => ProductReview::STATUS_REJECTED,
        ]);

        $this->get(route('products.show', $product))
            ->assertStatus(200)
            ->assertDontSee('Questionable comment');
    }
}
