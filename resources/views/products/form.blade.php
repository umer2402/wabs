@extends('layouts.app')

@section('content')
    <div class="page-title mb-3">{{ $product->exists ? 'Edit Product' : 'Add Product' }}</div>
    <div class="card card-soft">
        <div class="card-body p-4">
            <form action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                @csrf
                @if($product->exists) @method('PUT') @endif
                <div class="col-md-6">
                    <label class="form-label">Product Name</label>
                    <input class="form-control" name="product_name" value="{{ old('product_name', $product->product_name) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Category</label>
                    <select class="form-select" name="category_id">
                        <option value="">Select category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status" required>
                        @foreach($appConfig['product_statuses'] as $key => $label)
                            <option value="{{ $key }}" @selected(old('status', $product->status ?: 'active') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">SKU</label>
                    <input class="form-control" name="sku" value="{{ old('sku', $product->sku) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Product Code</label>
                    <input class="form-control" name="product_code" value="{{ old('product_code', $product->product_code) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Purchase Price</label>
                    <input class="form-control" name="purchase_price" step="0.01" type="number" value="{{ old('purchase_price', $product->purchase_price) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sale Price</label>
                    <input class="form-control" name="sale_price" step="0.01" type="number" value="{{ old('sale_price', $product->sale_price) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Stock Quantity</label>
                    <input class="form-control" name="stock_quantity" type="number" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Low Stock Alert</label>
                    <input class="form-control" name="low_stock_alert" type="number" value="{{ old('low_stock_alert', $product->low_stock_alert ?? 0) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Product Image</label>
                    <input class="form-control" name="product_image" type="file">
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="4">{{ old('description', $product->description) }}</textarea>
                </div>
                <div class="col-12">
                    <button class="btn text-white" style="background: #008283;" type="submit">Save Product</button>
                    <a class="btn btn-light" href="{{ route('products.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
