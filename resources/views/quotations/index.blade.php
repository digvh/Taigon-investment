@extends('layouts.app')

@section('title', 'My Quotations - Taigon Investments')

@section('content')
<div style="padding: 1rem 0;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.8rem; font-weight:800;"><i class="fas fa-file-invoice-dollar" style="color:var(--emerald-bright);"></i> My Quotation Requests</h1>
            <p style="color:var(--text-light);">View status, download PDF quotes, and accept or decline offers</p>
        </div>
        <a href="{{ route('quotations.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i> New Quotation Request
        </a>
    </div>

    <div class="card">
        <div class="card-body" style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Reference #</th>
                        <th>Organization</th>
                        <th>Items</th>
                        <th>Quoted Total</th>
                        <th>Status</th>
                        <th>Valid Until</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($quotations as $q)
                        <tr>
                            <td>
                                <strong>{{ $q->reference_number }}</strong>
                                @if($q->is_bulk_order)
                                    <span style="display:inline-block; margin-left:0.3rem; padding:0.1rem 0.45rem; border-radius:999px; font-size:0.7rem; background:rgba(56,189,248,0.2); color:#bae6fd;">Bulk</span>
                                @endif
                            </td>
                            <td>{{ $q->organization_name }}</td>
                            <td>{{ $q->items_count }} item(s)</td>
                            <td>TShs {{ number_format($q->total_amount, 0) }}</td>
                            <td><span style="color:var(--emerald-bright); font-weight:700;">{{ ucfirst($q->status) }}</span></td>
                            <td>{{ $q->valid_until ? $q->valid_until->format('M d, Y') : '—' }}</td>
                            <td>
                                <a href="{{ route('quotations.show', ['quotation' => $q->id, 'token' => $q->access_token]) }}" class="btn-secondary" style="padding:0.4rem 0.85rem; font-size:0.8rem;">
                                    View Quote
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; color:var(--text-light); padding:2rem 0;">
                                You have not submitted any quotation requests yet.
                            </td>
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
