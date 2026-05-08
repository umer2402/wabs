@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-title">Products</div>
            <div class="text-muted">Track stock, pricing, and availability for every item you sell.</div>
        </div>
        <a class="btn text-white" href="{{ route('products.create') }}" style="background: #008283;">Add Product</a>
    </div>

    <div class="card card-soft">
        <div class="card-body">
            <form class="row g-3 mb-4">
                <div class="col-md-4">
                    <input class="form-control" name="search" placeholder="Search name, SKU, code" value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="category_id">
                        <option value="">All categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? '') == $category->id)>{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select" name="status">
                        <option value="">All statuses</option>
                        @foreach($appConfig['product_statuses'] as $key => $label)
                            <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-outline-secondary w-100" type="submit">Filter</button>
                </div>
            </form>

            <div class="mb-3 text-muted small">
                Product slots remaining this month:
                <strong>{{ $remainingProductLimit === null ? 'Unlimited' : $remainingProductLimit }}</strong>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Sale Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($product->product_image)
                                            <img src="{{ \Illuminate\Support\Facades\Storage::url($product->product_image) }}" width="52" height="52" class="rounded" alt="">
                                        @endif
                                        <div>
                                            <div class="fw-semibold">{{ $product->product_name }}</div>
                                            <div class="text-muted small">SKU: {{ $product->sku ?: 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $product->category?->category_name ?? 'Uncategorized' }}</td>
                                <td>Rs. {{ number_format($product->sale_price, 2) }}</td>
                                <td>
                                    <span class="badge {{ $product->is_low_stock ? 'badge-soft-warning' : 'badge-soft-success' }}">
                                        {{ $product->stock_quantity }}
                                    </span>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ ucfirst($product->status) }}</span></td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('products.edit', $product) }}">Edit</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this product?')" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="empty-state">No products found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $products->links() }}
        </div>
    </div>
@endsection
