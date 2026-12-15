<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\ServiceRequest;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function sales(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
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

        $salesData = Order::where('order_status', '!=', Order::STATUS_CANCELLED)
            ->where(function ($q) {
                $q->where('payment_status', 'paid')
                    ->orWhereIn('order_status', [Order::STATUS_DELIVERED, Order::STATUS_COMPLETED]);
            })
            ->when($startDate, fn ($q) => $q->whereDate('order_date', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('order_date', '<=', $endDate))
            ->select(
                DB::raw("{$groupBy} as period"),
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(total_amount) as total_revenue'),
                DB::raw('AVG(total_amount) as average_order_value')
            )
            ->groupByRaw($groupBy)
            ->orderByRaw("{$groupBy} DESC")
            ->get();

        return view('admin.reports.sales', compact('salesData', 'period', 'label', 'startDate', 'endDate'));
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
            'low_stock_count' => Product::where('quantity', '>', 0)->where('quantity', '<=', 5)->count(),
            'out_of_stock_count' => Product::where('quantity', '<=', 0)->count(),
        ];

        return view('admin.reports.stock', compact('movements', 'summary'));
    }

    public function export(Request $request)
    {
        $validated = $request->validate([
            'type' => 'nullable|in:orders,products,payments,quotations,services',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        $type = $validated['type'] ?? 'orders';
        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        $safeCell = function ($value): string {
            $str = (string) ($value ?? '');
            if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
                return "'" . $str;
            }
            return $str;
        };

        $rows = [];
        $headers = [];

        if ($type === 'products') {
            $headers = ['ID', 'SKU', 'Name', 'Category', 'Brand', 'Price (TShs)', 'Stock', 'Sales Count', 'Status'];
            $items = Product::orderBy('name')->get();
            foreach ($items as $p) {
                $rows[] = [$p->id, $p->sku, $p->name, $p->category, $p->brand, $p->price, $p->quantity, $p->sales_count, $p->status];
            }
        } elseif ($type === 'payments') {
            $headers = ['Transaction Ref', 'Order Tracking', 'Method', 'Channel', 'Amount', 'Currency', 'Status', 'Provider Ref', 'Paid At'];
            $items = Payment::with('order')
                ->when($startDate, fn ($q) => $q->whereDate('created_at', '>=', $startDate))
                ->when($endDate, fn ($q) => $q->whereDate('created_at', '<=', $endDate))
                ->latest()->get();
            foreach ($items as $pay) {
                $rows[] = [
                    $pay->transaction_reference,
                    $pay->order->tracking_id ?? $pay->order_id,
                    $pay->provider,
                    $pay->channel,
                    $pay->amount,
                    $pay->currency,
                    $pay->status,
                    $pay->provider_reference,
                    optional($pay->paid_at ?? $pay->created_at)->toDateTimeString(),
                ];
            }
        } elseif ($type === 'quotations') {
            $headers = ['Reference #', 'Organization', 'Type', 'Contact', 'Email', 'Total (TShs)', 'Status', 'Valid Until', 'Created At'];
            $items = Quotation::when($startDate, fn ($q) => $q->whereDate('created_at', '>=', $startDate))
                ->when($endDate, fn ($q) => $q->whereDate('created_at', '<=', $endDate))
                ->latest()->get();
            foreach ($items as $q) {
                $rows[] = [
                    $q->reference_number,
                    $q->organization_name,
                    $q->organization_type,
                    $q->contact_name,
                    $q->email,
                    $q->total_amount,
                    $q->status,
                    optional($q->valid_until)->toDateString(),
                    $q->created_at->toDateTimeString(),
                ];
            }
        } elseif ($type === 'services') {
            $headers = ['Reference #', 'Customer', 'Phone', 'Location', 'Category', 'Device', 'Estimate (TShs)', 'Actual (TShs)', 'Status', 'Created At'];
            $items = ServiceRequest::when($startDate, fn ($q) => $q->whereDate('created_at', '>=', $startDate))
                ->when($endDate, fn ($q) => $q->whereDate('created_at', '<=', $endDate))
                ->latest()->get();
            foreach ($items as $sr) {
                $rows[] = [
                    $sr->reference_number ?? ('SRV-' . $sr->id),
                    $sr->customer_name,
                    $sr->phone,
                    $sr->location,
                    $sr->category_label,
                    $sr->device_type,
                    $sr->estimated_cost,
                    $sr->actual_cost,
                    $sr->status,
                    $sr->created_at->toDateTimeString(),
                ];
            }
        } else {
            $headers = ['Order ID', 'Tracking ID', 'Customer', 'City', 'Region', 'Subtotal', 'Discount', 'Delivery Fee', 'Total', 'Payment Status', 'Order Status', 'Created At'];
            $items = Order::when($startDate, fn ($q) => $q->whereDate('created_at', '>=', $startDate))
                ->when($endDate, fn ($q) => $q->whereDate('created_at', '<=', $endDate))
                ->latest()->get();
            foreach ($items as $o) {
                $rows[] = [
                    $o->id,
                    $o->tracking_id,
                    trim($o->first_name . ' ' . $o->last_name),
                    $o->city,
                    $o->state,
                    $o->subtotal_amount,
                    $o->discount_amount,
                    $o->delivery_fee,
                    $o->total_amount,
                    $o->payment_status,
                    $o->order_status,
                    $o->created_at->toDateTimeString(),
                ];
            }
        }

        $filename = 'taigon-' . $type . '-report-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($headers, $rows, $safeCell) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $headers);
            foreach ($rows as $row) {
                fputcsv($handle, array_map($safeCell, $row));
            }
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
