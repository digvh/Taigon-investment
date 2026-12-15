@extends('layouts.app')

@section('title', 'Quotations & Bulk RFQ - Admin')

@section('content')
<div class="admin-page" style="padding: 1rem 0;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.8rem; font-weight:800;"><i class="fas fa-file-invoice-dollar" style="color:var(--emerald-bright);"></i> Business Quotations &amp; Bulk RFQs</h1>
            <p style="color:var(--text-light);">Review institutional quotes, set custom pricing/discounts, and convert accepted quotes to orders</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Dashboard</a>
    </div>

    <div style="display:flex; gap:0.5rem; flex-wrap:wrap; margin-bottom:1.25rem;">
        <a href="{{ route('admin.quotations.index') }}" class="nav-link {{ !request('status') && !request('bulk') ? 'active' : '' }}" style="border:1px solid rgba(255,255,255,0.12);">All ({{ $counts['all'] }})</a>
        <a href="{{ route('admin.quotations.index', ['status' => 'pending']) }}" class="nav-link {{ request('status') === 'pending' ? 'active' : '' }}" style="border:1px solid rgba(255,255,255,0.12);">Pending ({{ $counts['pending'] }})</a>
        <a href="{{ route('admin.quotations.index', ['status' => 'quoted']) }}" class="nav-link {{ request('status') === 'quoted' ? 'active' : '' }}" style="border:1px solid rgba(255,255,255,0.12);">Quoted ({{ $counts['quoted'] }})</a>
        <a href="{{ route('admin.quotations.index', ['status' => 'accepted']) }}" class="nav-link {{ request('status') === 'accepted' ? 'active' : '' }}" style="border:1px solid rgba(255,255,255,0.12);">Accepted ({{ $counts['accepted'] }})</a>
        <a href="{{ route('admin.quotations.index', ['bulk' => 1]) }}" class="nav-link {{ request('bulk') ? 'active' : '' }}" style="border:1px solid rgba(255,255,255,0.12);">Bulk Orders ({{ $counts['bulk'] }})</a>
    </div>

    <div class="card">
        <div class="card-body" style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Ref #</th>
                        <th>Organization</th>
                        <th>Contact</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($quotations as $q)
                        <tr>
                            <td>
                                <strong>{{ $q->reference_number }}</strong>
                                @if($q->is_bulk_order)
                                    <span style="display:inline-block; margin-left:0.25rem; padding:0.1rem 0.45rem; border-radius:999px; font-size:0.7rem; background:rgba(56,189,248,0.2); color:#bae6fd;">Bulk</span>
                                @endif
                            </td>
                            <td>
                                {{ $q->organization_name }}
                                <div style="font-size:0.76rem; color:var(--text-light);">{{ $q->organization_type_label }}</div>
                            </td>
                            <td>
                                {{ $q->contact_name }}
                                <div style="font-size:0.76rem; color:var(--text-light);">{{ $q->email }} &bull; {{ $q->phone }}</div>
                            </td>
                            <td>{{ $q->items_count }}</td>
                            <td>TShs {{ number_format($q->total_amount, 0) }}</td>
                            <td>{{ ucfirst($q->status) }}</td>
                            <td>
                                <a href="{{ route('admin.quotations.show', $q) }}" class="btn-primary" style="padding:0.4rem 0.85rem; font-size:0.78rem;">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; color:var(--text-light); padding:2rem 0;">No quotation requests yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div style="margin-top:1.25rem;">
                {{ $quotations->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
