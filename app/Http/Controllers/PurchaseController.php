<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchaseRequest;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Services\ActivityLogService;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function __construct(
        private readonly StockService $stockService,
        private readonly ActivityLogService $activityLogService,
    ) {
    }

    public function index(): View
    {
        return view('purchases.index', [
            'purchases' => Purchase::forBusiness($this->business()->id)->with('supplier')->latest('purchase_date')->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('purchases.form', [
            'purchase' => new Purchase([
                'purchase_date' => now()->toDateString(),
            ]),
            'suppliers' => Supplier::forBusiness($this->business()->id)->where('status', 'active')->orderBy('supplier_name')->get(),
            'products' => Product::forBusiness($this->business()->id)->where('status', 'active')->orderBy('product_name')->get(),
        ]);
    }

    public function store(PurchaseRequest $request): RedirectResponse
    {
        $purchase = DB::transaction(function () use ($request) {
            $items = collect($request->validated()['items']);
            $subtotal = (float) $items->sum(fn ($item) => $item['quantity'] * $item['cost_price']);

            $purchase = Purchase::create([
                'business_id' => $this->business()->id,
                'supplier_id' => $request->validated()['supplier_id'] ?? null,
                'reference_no' => $request->validated()['reference_no'] ?? null,
                'purchase_date' => $request->validated()['purchase_date'],
                'subtotal' => $subtotal,
                'total_amount' => $subtotal,
                'notes' => $request->validated()['notes'] ?? null,
                'created_by' => $this->user()?->id,
            ]);

            $products = Product::forBusiness($this->business()->id)
                ->whereIn('id', $items->pluck('product_id')->all())
                ->get()
                ->keyBy('id');

            foreach ($items as $row) {
                $product = $products->get((int) $row['product_id']);

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product?->id,
                    'product_name' => $product?->product_name ?? 'Product',
                    'quantity' => $row['quantity'],
                    'cost_price' => $row['cost_price'],
                    'total' => $row['quantity'] * $row['cost_price'],
                ]);
            }

            $purchase->load('items.product');
            $this->stockService->addForPurchase($purchase, $this->user());

            return $purchase;
        });

        $this->activityLogService->log(
            'purchase.created',
            "Purchase {$purchase->reference_no} created.",
            $this->business(),
            $this->user(),
            ['purchase_id' => $purchase->id]
        );

        return redirect()
            ->route('purchases.show', $purchase)
            ->with('success', 'Purchase recorded successfully.');
    }

    public function show(Purchase $purchase): View
    {
        $this->ensureBusinessOwnership($purchase);
        $purchase->load(['supplier', 'items.product', 'creator']);

        return view('purchases.show', compact('purchase'));
    }
}
