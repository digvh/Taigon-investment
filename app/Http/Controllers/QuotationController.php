<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Quotation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class QuotationController extends Controller
{
    public function create(Request $request)
    {
        $isBulkOrder = $request->routeIs('bulk-orders.create') || $request->boolean('bulk');
        $products = Product::where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'sku', 'price', 'discount_price', 'category']);

        $organizationTypes = Quotation::ORGANIZATION_TYPES;
        $preselectedProductId = $request->integer('product_id') ?: null;

        return view('quotations.create', compact('products', 'organizationTypes', 'isBulkOrder', 'preselectedProductId'));
    }

    public function store(Request $request)
    {
        if ($request->filled('website')) {
            return redirect()->route('quotations.create')
                ->with('success', 'Thank you! Your quotation request has been received.');
        }

        $validated = $request->validate([
            'is_bulk_order' => 'nullable|boolean',
            'organization_name' => 'required|string|max:180',
            'organization_type' => ['required', Rule::in(array_keys(Quotation::ORGANIZATION_TYPES))],
            'contact_name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:30',
            'city' => 'nullable|string|max:100',
            'region' => 'nullable|string|max:100',
            'delivery_address' => 'nullable|string|max:500',
            'special_requirements' => 'nullable|string|max:2000',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|integer|exists:products,id',
            'items.*.custom_name' => 'nullable|string|max:255',
            'items.*.quantity' => 'required|integer|min:1|max:100000',
            'items.*.notes' => 'nullable|string|max:255',
        ]);

        $quotation = DB::transaction(function () use ($validated, $request) {
            $quotation = Quotation::create([
                'user_id' => Auth::id(),
                'is_bulk_order' => $request->boolean('is_bulk_order'),
                'organization_name' => $validated['organization_name'],
                'organization_type' => $validated['organization_type'],
                'contact_name' => $validated['contact_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'city' => $validated['city'] ?? null,
                'region' => $validated['region'] ?? null,
                'delivery_address' => $validated['delivery_address'] ?? null,
                'special_requirements' => $validated['special_requirements'] ?? null,
                'status' => Quotation::STATUS_PENDING,
            ]);

            $productIds = collect($validated['items'])->pluck('product_id')->filter()->unique();
            $products = $productIds->isNotEmpty()
                ? Product::whereIn('id', $productIds)->get()->keyBy('id')
                : collect();

            foreach ($validated['items'] as $row) {
                $product = !empty($row['product_id']) ? $products->get((int) $row['product_id']) : null;
                $itemName = $product ? $product->name : trim((string) ($row['custom_name'] ?? ''));
                if ($itemName === '') {
                    continue;
                }
                $qty = (int) $row['quantity'];
                $unitPrice = $product ? $product->promotional_price : 0.0;

                $quotation->items()->create([
                    'product_id' => $product?->id,
                    'item_name' => $itemName,
                    'quantity' => $qty,
                    'requested_unit_price' => $unitPrice,
                    'quoted_unit_price' => $unitPrice,
                    'line_total' => round($unitPrice * $qty, 2),
                    'notes' => $row['notes'] ?? null,
                ]);
            }

            $quotation->recalculateTotals();
            return $quotation;
        });

        return redirect()
            ->route('quotations.show', ['quotation' => $quotation->id, 'token' => $quotation->access_token])
            ->with('success', "Quotation request {$quotation->reference_number} submitted! Save your reference number to track status.");
    }

    public function customerIndex()
    {
        $quotations = Quotation::withCount('items')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('quotations.index', compact('quotations'));
    }

    public function lookup(Request $request)
    {
        $data = $request->validate([
            'reference_number' => 'required|string|max:40',
            'email' => 'required|email|max:150',
        ]);

        $quotation = Quotation::where('reference_number', strtoupper(trim($data['reference_number'])))
            ->whereRaw('LOWER(email) = ?', [strtolower(trim($data['email']))])
            ->first();

        if (!$quotation) {
            return back()->with('error', 'No quotation found matching that reference number and email.')->withInput();
        }

        return redirect()->route('quotations.show', [
            'quotation' => $quotation->id,
            'token' => $quotation->access_token,
        ]);
    }

    public function show(Request $request, Quotation $quotation)
    {
        $this->authorizeQuotation($request, $quotation);
        $quotation->load(['items.product', 'convertedOrder']);
        $token = $request->query('token', $quotation->access_token);

        return view('quotations.show', compact('quotation', 'token'));
    }

    public function pdf(Request $request, Quotation $quotation)
    {
        $this->authorizeQuotation($request, $quotation);
        $quotation->load(['items.product']);

        if ($request->boolean('download')) {
            $html = view('quotations.pdf', ['quotation' => $quotation, 'isDownload' => true])->render();
            $filename = 'taigon-quotation-' . $quotation->reference_number . '.html';
            return response($html, 200, [
                'Content-Type' => 'text/html; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        }

        return view('quotations.pdf', ['quotation' => $quotation, 'isDownload' => false]);
    }

    public function accept(Request $request, Quotation $quotation)
    {
        $this->authorizeQuotation($request, $quotation);

        if (!$quotation->canRespond()) {
            return back()->with('error', 'This quotation cannot be accepted (either not yet quoted or expired).');
        }

        $quotation->update([
            'status' => Quotation::STATUS_ACCEPTED,
            'responded_at' => now(),
        ]);

        return back()->with('success', 'Quotation accepted! Our sales team will process your order shortly.');
    }

    public function reject(Request $request, Quotation $quotation)
    {
        $this->authorizeQuotation($request, $quotation);

        if (!$quotation->canRespond()) {
            return back()->with('error', 'This quotation cannot be rejected.');
        }

        $quotation->update([
            'status' => Quotation::STATUS_REJECTED,
            'responded_at' => now(),
        ]);

        return back()->with('info', 'Quotation marked as declined.');
    }

    protected function authorizeQuotation(Request $request, Quotation $quotation): void
    {
        $user = Auth::user();
        if ($user && ($user->isAdmin() || ($quotation->user_id !== null && (int) $quotation->user_id === (int) $user->id))) {
            return;
        }

        $token = (string) ($request->query('token') ?: $request->input('token'));
        if ($token !== '' && hash_equals($quotation->access_token, $token)) {
            return;
        }

        abort(403, 'You are not authorized to access this quotation.');
    }
}
