@extends('layouts.app')

@section('title', 'Reports - Admin')

@section('content')
<div class="admin-page">
    <div class="page-header">
        <div>
            <h1><i class="fas fa-chart-bar"></i> Reports</h1>
            <p>View sales and stock reports</p>
        </div>
    </div>

    <div class="reports-grid">
        <a href="{{ route('admin.reports.sales') }}" class="report-card">
            <div class="report-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="report-content">
                <h3>Sales Report</h3>
                <p>View sales data, revenue, and order statistics</p>
            </div>
            <span class="report-arrow"><i class="fas fa-arrow-right"></i></span>
        </a>

        <a href="{{ route('admin.reports.stock') }}" class="report-card">
            <div class="report-icon">
                <i class="fas fa-warehouse"></i>
            </div>
            <div class="report-content">
                <h3>Stock Report</h3>
                <p>View stock movements and inventory status</p>
            </div>
            <span class="report-arrow"><i class="fas fa-arrow-right"></i></span>
        </a>
    </div>

    <div class="card" style="margin-top:2rem; padding:1.5rem; background:#fff; border-radius:var(--radius-lg); border:1px solid var(--border);">
        <h3 style="margin-bottom:0.85rem; color:#0f172a;"><i class="fas fa-file-csv" style="color:#059669;"></i> Export Reports (CSV)</h3>
        <form method="POST" action="{{ route('admin.reports.export') }}" style="display:flex; gap:0.75rem; flex-wrap:wrap; align-items:flex-end;">
            @csrf
            <div>
                <label style="display:block; font-size:0.8rem; color:#475569; margin-bottom:0.3rem;">Report Dataset</label>
                <select name="type" style="padding:0.55rem 0.75rem; border:1px solid #cbd5e1; border-radius:8px;">
                    <option value="orders">Orders &amp; Revenue</option>
                    <option value="payments">Payments &amp; Refunds</option>
                    <option value="products">Inventory &amp; Products</option>
                    <option value="quotations">Business Quotations (RFQ)</option>
                    <option value="services">IT Service Bookings</option>
                </select>
            </div>
            <div>
                <label style="display:block; font-size:0.8rem; color:#475569; margin-bottom:0.3rem;">Start Date</label>
                <input type="date" name="start_date" style="padding:0.5rem 0.75rem; border:1px solid #cbd5e1; border-radius:8px;">
            </div>
            <div>
                <label style="display:block; font-size:0.8rem; color:#475569; margin-bottom:0.3rem;">End Date</label>
                <input type="date" name="end_date" style="padding:0.5rem 0.75rem; border:1px solid #cbd5e1; border-radius:8px;">
            </div>
            <button type="submit" class="btn-primary" style="padding:0.6rem 1.2rem;">
                <i class="fas fa-download"></i> Export CSV
            </button>
        </form>
    </div>
</div>

<style>
    .admin-page { padding: 1rem 0; }
    .page-header {
        margin-bottom: 2rem;
    }
    .page-header h1 {
        font-size: 1.8rem; font-weight: 700;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .page-header p { color: var(--text-mid); font-size: 0.95rem; }
    .reports-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
    }
    .report-card {
        background: white;
        border-radius: var(--radius-lg);
        border: 1px solid var(--border);
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1.5rem;
        text-decoration: none;
        color: inherit;
        transition: all 0.3s;
    }
    .report-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary);
    }
    .report-icon {
        width: 60px; height: 60px;
        background: rgba(14,165,233,0.1);
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .report-icon i {
        font-size: 1.8rem;
        color: var(--primary);
    }
    .report-content { flex: 1; }
    .report-content h3 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }
    .report-content p {
        font-size: 0.85rem;
        color: var(--text-mid);
        margin: 0;
    }
    .report-arrow {
        font-size: 1.2rem;
        color: var(--text-light);
        transition: all 0.3s;
    }
    .report-card:hover .report-arrow {
        transform: translateX(4px);
        color: var(--primary);
    }

    @media (max-width: 768px) {
        .reports-grid { grid-template-columns: 1fr; }
        .report-card { padding: 1rem; }
    }
</style>
@endsection