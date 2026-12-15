<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function sales(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $driver = DB::getDriverName();

        $groupBy = match ($driver) {
            'pgsql' => match ($period) {
                'daily'  => "TO_CHAR(order_date, 'YYYY-MM-DD')",
                'yearly' => "TO_CHAR(order_date, 'YYYY')",
                default  => "TO_CHAR(order_date, 'YYYY-MM')",
            },
            'sqlite' => match ($period) {
                'daily'  => "strftime('%Y-%m-%d', order_date)",
                'yearly' => "strftime('%Y', order_date)",
                default  => "strftime('%Y-%m', order_date)",
            },
            default => match ($period) {
                'daily'  => 'DATE(order_date)',
                'yearly' => 'YEAR(order_date)',
                default  => "DATE_FORMAT(order_date, '%Y-%m')",
            },
        };

        $label = match ($period) {
            'daily'   => 'Day',
            'yearly'  => 'Year',
            default   => 'Month',
        };

        $salesData = Order::completed()
            ->select(
                DB::raw("{$groupBy} as period"),
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(total_amount) as total_revenue'),
                DB::raw('AVG(total_amount) as average_order_value')
            )
            ->groupBy('period')
            ->orderBy('period', 'desc')
            ->get();

        return view('admin.reports.sales', compact('salesData', 'period', 'label'));
    }

    public function stock(Request $request)
    {
        $movements = StockMovement::with(['product', 'performer'])
            ->orderBy('created_at', 'desc')
            ->paginate(30);

        $summary = [
            'total_in' => StockMovement::in()->sum('quantity'),
            'total_out' => StockMovement::out()->sum('quantity'),
            'current_stock' => Product::sum('quantity'),
            'low_stock_count' => Product::lowStock(5)->count(),
        ];

        return view('admin.reports.stock', compact('movements', 'summary'));
    }

    public function export(Request $request)
    {
        // Implement CSV export here
        return back()->with('info', 'Export functionality coming soon.');
    }
}
