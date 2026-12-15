@extends('layouts.app')

@section('title', 'Review Moderation - Admin')

@section('content')
<div class="admin-page" style="padding: 1rem 0;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.8rem; font-weight:800;"><i class="fas fa-star" style="color:var(--emerald-bright);"></i> Product Review Moderation</h1>
            <p style="color:var(--text-light);">Moderate verified customer reviews and handle reported content</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Admin Dashboard
        </a>
    </div>

    <div style="display:flex; gap:0.5rem; flex-wrap:wrap; margin-bottom:1.25rem;">
        @foreach(['all' => 'All', 'reported' => 'Reported', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label)
            <a href="{{ route('admin.reviews.index', ['filter' => $key]) }}"
               class="nav-link {{ $filter === $key ? 'active' : '' }}"
               style="border:1px solid rgba(255,255,255,0.12);">
                {{ $label }} ({{ $counts[$key] ?? 0 }})
            </a>
        @endforeach
    </div>

    <div class="card">
        <div class="card-body" style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Customer</th>
                        <th>Rating &amp; Review</th>
                        <th>Reports</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr>
                            <td>
                                <a href="{{ route('products.show', $review->product_id) }}" style="color:var(--emerald-bright); font-weight:600;">
                                    {{ $review->product?->name ?? ('Product #' . $review->product_id) }}
                                </a>
                            </td>
                            <td>
                                {{ $review->user?->full_name ?: ($review->user?->username ?? 'User #' . $review->user_id) }}
                                <div style="font-size:0.75rem; color:var(--text-light);">Order #{{ $review->order_id }}</div>
                            </td>
                            <td style="max-width:340px;">
                                <div style="color:#fbbf24;">{{ $review->rating }}/5 ★</div>
                                @if($review->title)
                                    <strong>{{ $review->title }}</strong>
                                @endif
                                <p style="font-size:0.85rem; color:var(--text-mid); margin-top:0.2rem;">{{ $review->comment }}</p>
                            </td>
                            <td>
                                @if($review->report_count > 0)
                                    <span style="color:#fca5a5; font-weight:700;">{{ $review->report_count }} report(s)</span>
                                @else
                                    <span style="color:var(--text-light);">0</span>
                                @endif
                            </td>
                            <td>{{ ucfirst($review->status) }}</td>
                            <td>
                                <div style="display:flex; gap:0.4rem; flex-wrap:wrap;">
                                    @if($review->status !== 'approved')
                                        <form action="{{ route('admin.reviews.moderate', $review) }}" method="POST">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="btn-primary" style="padding:0.35rem 0.7rem; font-size:0.75rem;">Approve</button>
                                        </form>
                                    @endif
                                    @if($review->status !== 'rejected')
                                        <form action="{{ route('admin.reviews.moderate', $review) }}" method="POST">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="btn-secondary" style="padding:0.35rem 0.7rem; font-size:0.75rem;">Reject</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-danger" style="padding:0.35rem 0.7rem; font-size:0.75rem;" onclick="return confirm('Delete this review permanently?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; color:var(--text-light); padding:2rem 0;">
                                No reviews matching this filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div style="margin-top:1.25rem;">
                {{ $reviews->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
