<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use App\Services\CacheService;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function __construct(protected ImageService $imageService) {}

    public function index(Request $request)
    {
        $query = ProductReview::with(['product', 'user', 'reports']);

        $filter = $request->get('filter', 'all');
        match ($filter) {
            'reported' => $query->where('report_count', '>', 0),
            'pending' => $query->where('status', ProductReview::STATUS_PENDING),
            'approved' => $query->where('status', ProductReview::STATUS_APPROVED),
            'rejected' => $query->where('status', ProductReview::STATUS_REJECTED),
            default => null,
        };

        $reviews = $query->orderByDesc('report_count')->latest()->paginate(20);

        $counts = [
            'all' => ProductReview::count(),
            'reported' => ProductReview::where('report_count', '>', 0)->count(),
            'pending' => ProductReview::where('status', ProductReview::STATUS_PENDING)->count(),
            'approved' => ProductReview::where('status', ProductReview::STATUS_APPROVED)->count(),
            'rejected' => ProductReview::where('status', ProductReview::STATUS_REJECTED)->count(),
        ];

        return view('admin.reviews.index', compact('reviews', 'filter', 'counts'));
    }

    public function moderate(Request $request, ProductReview $review)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,pending,rejected',
        ]);

        $review->update([
            'status' => $validated['status'],
            'moderated_by' => Auth::id(),
            'moderated_at' => now(),
        ]);

        CacheService::clearProductCaches();

        return back()->with('success', "Review #{$review->id} marked as {$validated['status']}.");
    }

    public function destroy(ProductReview $review)
    {
        foreach ((array) $review->photos as $path) {
            $this->imageService->delete($path);
        }

        $review->delete();
        CacheService::clearProductCaches();

        return back()->with('success', 'Review deleted.');
    }
}
