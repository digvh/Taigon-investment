@extends('layouts.app')

@section('title', 'Promotions & Coupons - Admin')

@section('content')
<div class="admin-page" style="padding: 1rem 0;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.8rem; font-weight:800;"><i class="fas fa-tags" style="color:var(--emerald-bright);"></i> Promotions &amp; Coupon Codes</h1>
            <p style="color:var(--text-light);">Manage storewide, category, and product discounts with usage &amp; date limits</p>
        </div>
        <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
            <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Dashboard</a>
            <a href="{{ route('admin.promotions.create') }}" class="btn-primary">
                <i class="fas fa-plus"></i> New Promotion
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body" style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name / Code</th>
                        <th>Discount</th>
                        <th>Scope</th>
                        <th>Schedule</th>
                        <th>Usage</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($promotions as $promo)
                        <tr>
                            <td>
                                <strong>{{ $promo->name }}</strong>
                                @if($promo->code)
                                    <div style="margin-top:0.2rem;">
                                        <span style="padding:0.15rem 0.5rem; border-radius:6px; background:rgba(56,189,248,0.18); color:#bae6fd; font-family:monospace; font-size:0.78rem;">
                                            {{ $promo->code }}
                                        </span>
                                    </div>
                                @else
                                    <div style="font-size:0.76rem; color:var(--emerald-bright);">Automatic Promo</div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $promo->badge_text }}</strong>
                                @if($promo->min_order_amount)
                                    <div style="font-size:0.75rem; color:var(--text-light);">Min: TShs {{ number_format($promo->min_order_amount, 0) }}</div>
                                @endif
                            </td>
                            <td>
                                {{ ucfirst($promo->scope) }}
                                @if($promo->scope === 'category')
                                    <div style="font-size:0.76rem; color:var(--text-light);">{{ $promo->target_category }}</div>
                                @elseif($promo->scope === 'product')
                                    <div style="font-size:0.76rem; color:var(--text-light);">{{ $promo->products_count }} product(s)</div>
                                @endif
                            </td>
                            <td style="font-size:0.82rem;">
                                <div>From: {{ $promo->starts_at ? $promo->starts_at->format('M d, Y') : 'Always' }}</div>
                                <div>Until: {{ $promo->ends_at ? $promo->ends_at->format('M d, Y') : 'No expiry' }}</div>
                            </td>
                            <td style="font-size:0.84rem;">
                                {{ $promo->used_count }}{{ $promo->usage_limit ? ' / ' . $promo->usage_limit : ' uses' }}
                                @if($promo->per_customer_limit)
                                    <div style="font-size:0.74rem; color:var(--text-light);">{{ $promo->per_customer_limit }}/customer</div>
                                @endif
                            </td>
                            <td>
                                <span style="color: {{ $promo->is_active ? 'var(--emerald-bright)' : 'var(--danger)' }}; font-weight:700;">
                                    {{ $promo->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div style="display:flex; gap:0.4rem; flex-wrap:wrap;">
                                    <a href="{{ route('admin.promotions.edit', $promo) }}" class="btn-secondary" style="padding:0.35rem 0.7rem; font-size:0.75rem;">Edit</a>
                                    <form action="{{ route('admin.promotions.toggle', $promo) }}" method="POST">
                                        @csrf @method('PUT')
                                        <button type="submit" class="btn-secondary" style="padding:0.35rem 0.7rem; font-size:0.75rem;">
                                            {{ $promo->is_active ? 'Disable' : 'Enable' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.promotions.destroy', $promo) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-danger" style="padding:0.35rem 0.7rem; font-size:0.75rem;" onclick="return confirm('Delete this promotion?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; color:var(--text-light); padding:2rem 0;">
                                No promotions created yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div style="margin-top:1.25rem;">
                {{ $promotions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
