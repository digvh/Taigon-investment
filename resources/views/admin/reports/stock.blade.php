@extends('layouts.app')

@section('title', 'Stock Report - Admin')

@section('content')
<div class="admin-page">
    <div class="page-header">
        <div>
            <h1><i class="fas fa-warehouse"></i> Stock Report</h1>
            <p>View stock movements and inventory status</p>
        </div>
        <a href="{{ route('admin.reports.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Reports
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="summary-grid">
        <div class="summary-card">
            <span class="summary-label">Total Stock In</span>
            <span class="summary-value">{{ $summary['total_in'] ?? 0 }}</span>
        </div>
        <div class="summary-card">
            <span class="summary-label">Total Stock Out</span>
            <span class="summary-value">{{ $summary['total_out'] ?? 0 }}</span>
        </div>
        <div class="summary-card">
            <span class="summary-label">Current Stock</span>
            <span class="summary-value">{{ $summary['current_stock'] ?? 0 }}</span>
        </div>
        <div class="summary-card">
            <span class="summary-label">Low Stock Items</span>
            <span class="summary-value" style="color: var(--danger);">
                {{ $summary['low_stock_count'] ?? 0 }}
            </span>
        </div>
    </div>

    <!-- Stock Movements -->
    <div class="card">
        <div class="card-header">
            <span><i class="fas fa-history"></i> Stock Movements</span>
        </div>
        <div class="card-body table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Product</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Previous</th>
                        <th>New</th>
                        <th>Notes</th>
                        <th>By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $movement)
                        <tr>
                            <td>{{ $movement->created_at->format('M j, Y g:i A') }}</td>
                            <td>
                                <a href="{{ route('admin.products.edit', $movement->product) }}">
                                    {{ $movement->product->name }}
                                </a>
                            </td>
                            <td>
                                <span class="status-badge status-{{ $movement->type }}">
                                    {{ $movement->type == 'in' ? 'Stock In' : 'Stock Out' }}
                                </span>
                            </td>
                            <td>
                                <span style="color: {{ $movement->type == 'in' ? 'var(--success)' : 'var(--danger)' }}; font-weight: 600;">
                                    {{ $movement->quantity }}
                                </span>
                            </td>
                            <td>{{ $movement->previous_quantity }}</td>
                            <td>{{ $movement->new_quantity }}</td>
                            <td>{{ $movement->notes ?? '—' }}</td>
                            <td>{{ $movement->performer->full_name ?? 'System' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No stock movements found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $movements->links() }}
        </div>
    </div>
</div>

<style>
    .admin-page { padding: 1rem 0; }
    .page-header {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;
    }
    .page-header h1 {
        font-size: 1.8rem; font-weight: 700;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .page-header p { color: var(--text-mid); font-size: 0.95rem; }
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .summary-card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        padding: 1.25rem;
        border: 1px solid var(--glass-border);
        display: flex; flex-direction: column;
        gap: 0.25rem;
    }
    .summary-label {
        font-size: 0.8rem; color: var(--text-mid);
        text-transform: uppercase; font-weight: 500;
    }
    .summary-value {
        font-size: 1.5rem; font-weight: 700;
        color: var(--text-dark);
    }
    .card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        border: 1px solid var(--glass-border);
        overflow: hidden;
    }
    .card-header {
        padding: 1rem 1.5rem;
        background: var(--surface-muted);
        border-bottom: 1px solid var(--border);
        font-weight: 600;
    }
    .card-body { padding: 1.5rem; }
    .card-footer {
        padding: 1rem 1.5rem;
        border-top: 1px solid var(--border);
        background: var(--surface-muted);
    }
    .table-responsive { overflow-x: auto; }
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table th, .data-table td {
        padding: 0.75rem 1rem;
        text-align: left;
        border-bottom: 1px solid var(--border);
    }
    .data-table th {
        background: var(--surface-muted);
        font-weight: 600; font-size: 0.8rem;
        color: var(--text-mid);
    }
    .data-table tr:hover { background: rgba(14,165,233,0.03); }
    .data-table .text-center { text-align: center; }
    .status-badge {
        display: inline-flex; align-items: center; gap: 0.3rem;
        padding: 0.25rem 0.75rem;
        border-radius: 2rem; font-size: 0.7rem; font-weight: 600;
    }
    .status-in { background: #d1fae5; color: #065f46; }
    .status-out { background: #fee2e2; color: #991b1b; }

    @media (max-width: 768px) {
        .summary-grid { grid-template-columns: 1fr 1fr; }
        .page-header { flex-direction: column; align-items: stretch; text-align: center; }
        .page-header .btn-secondary { justify-content: center; }
        .data-table { font-size: 0.75rem; }
        .data-table th, .data-table td { padding: 0.5rem; }
    }
    @media (max-width: 480px) {
        .summary-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection