<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\SubscriptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly SubscriptionService $subscriptionService,
    ) {
    }

    public function index(Request $request): View
    {
        $query = Product::forBusiness($this->business()->id)
            ->with('category')
            ->latest();

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('product_name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('product_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        return view('products.index', [
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => Category::forBusiness($this->business()->id)->orderBy('category_name')->get(),
            'filters' => $request->only(['search', 'category_id', 'status']),
            'remainingProductLimit' => $this->subscriptionService->remaining($this->business(), 'products'),
        ]);
    }

    public function create(): View
    {
        return view('products.form', [
            'product' => new Product(),
            'categories' => Category::forBusiness($this->business()->id)->orderBy('category_name')->get(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $this->subscriptionService->enforce($this->business(), 'products');

        $data = $request->validated();
        $data['business_id'] = $this->business()->id;

        if ($request->hasFile('product_image')) {
            $data['product_image'] = $request->file('product_image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        $this->ensureBusinessOwnership($product);

        return view('products.form', [
            'product' => $product,
            'categories' => Category::forBusiness($this->business()->id)->orderBy('category_name')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $this->ensureBusinessOwnership($product);
        $data = $request->validated();

        if ($request->hasFile('product_image')) {
            if ($product->product_image) {
                Storage::disk('public')->delete($product->product_image);
            }

            $data['product_image'] = $request->file('product_image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->ensureBusinessOwnership($product);

        if ($product->product_image) {
            Storage::disk('public')->delete($product->product_image);
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
