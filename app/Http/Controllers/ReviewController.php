<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\ProductReviewReport;
use App\Services\CacheService;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function __construct(protected ImageService $imageService) {}

    public function store(Request $request, Product $product)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $orderId = $user->firstUnreviewedVerifiedOrderId($product->id);
        if ($orderId === null) {
            $alreadyReviewed = ProductReview::where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->exists();

            $message = $alreadyReviewed
                ? 'You have already submitted a review for your verified purchase of this product.'
                : 'Only verified purchasers with a delivered or completed order can review this product.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }

            return back()->with('error', $message);
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:150',
            'comment' => 'required|string|min:5|max:2000',
            'photos' => 'nullable|array|max:3',
            'photos.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $photoPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $photoPaths[] = $this->imageService->upload($photo, 'reviews', 800, 800);
            }
        }

        ProductReview::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'order_id' => $orderId,
            'rating' => (int) $validated['rating'],
            'title' => $validated['title'] ?? null,
            'comment' => trim($validated['comment']),
            'photos' => !empty($photoPaths) ? $photoPaths : null,
            'is_verified_purchase' => true,
            'status' => ProductReview::STATUS_APPROVED,
        ]);

        CacheService::clearProductCaches();

        return redirect()->to(route('products.show', $product) . '#reviews')
            ->with('success', 'Thank you! Your verified review has been published.');
    }

    public function report(Request $request, ProductReview $review)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:120',
            'details' => 'nullable|string|max:500',
        ]);

        $userId = Auth::id();
        $ip = $request->ip();

        $duplicateQuery = ProductReviewReport::where('review_id', $review->id);
        if ($userId) {
            $duplicateQuery->where('user_id', $userId);
        } else {
            $duplicateQuery->whereNull('user_id')->where('ip_address', $ip);
        }

        if ($duplicateQuery->exists()) {
            return back()->with('info', 'You have already reported this review.');
        }

        ProductReviewReport::create([
            'review_id' => $review->id,
            'user_id' => $userId,
            'ip_address' => $ip,
            'reason' => $validated['reason'],
            'details' => $validated['details'] ?? null,
        ]);

        $review->increment('report_count');

        return back()->with('success', 'Review reported to our moderation team.');
    }
}
