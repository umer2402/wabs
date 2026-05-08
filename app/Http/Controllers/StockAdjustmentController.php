<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockAdjustmentRequest;
use App\Models\Product;
use App\Models\StockAdjustment;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StockAdjustmentController extends Controller
{
    public function __construct(
        private readonly StockService $stockService,
    ) {
    }

    public function index(): View
    {
        return view('stock-adjustments.index', [
            'adjustments' => StockAdjustment::forBusiness($this->business()->id)->with('product')->latest('adjusted_at')->paginate(12),
            'adjustment' => new StockAdjustment([
                'adjusted_at' => now()->toDateTimeString(),
            ]),
            'products' => Product::forBusiness($this->business()->id)->orderBy('product_name')->get(),
        ]);
    }

    public function store(StockAdjustmentRequest $request): RedirectResponse
    {
        $adjustment = StockAdjustment::create([
            ...$request->validated(),
            'business_id' => $this->business()->id,
            'created_by' => $this->user()?->id,
        ]);

        $adjustment->load('product');
        $this->stockService->applyAdjustment($adjustment, $this->user());

        return redirect()
            ->route('stock-adjustments.index')
            ->with('success', 'Stock adjustment recorded successfully.');
    }
}
