@extends('layouts.app')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-soft">
                <div class="card-body p-4">
                    <div class="page-title mb-3">Stock Adjustment</div>
                    <form action="{{ route('stock-adjustments.store') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-12">
                            <select class="form-select" name="product_id" required>
                                <option value="">Select product</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->product_name }} ({{ $product->stock_quantity }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12"><input class="form-control" name="adjustment_type" placeholder="increase / decrease / damage" required></div>
                        <div class="col-12"><input class="form-control" name="quantity" type="number" min="1" placeholder="Quantity" required></div>
                        <div class="col-12"><input class="form-control" name="adjusted_at" type="datetime-local" value="{{ now()->format('Y-m-d\TH:i') }}"></div>
                        <div class="col-12"><textarea class="form-control" name="reason" placeholder="Reason" rows="3"></textarea></div>
                        <div class="col-12"><button class="btn text-white" style="background: #008283;" type="submit">Save Adjustment</button></div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card card-soft">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Recent Adjustments</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Product</th><th>Type</th><th>Quantity</th><th>Date</th><th>Reason</th></tr></thead>
                            <tbody>
                                @forelse($adjustments as $item)
                                    <tr>
                                        <td>{{ $item->product?->product_name }}</td>
                                        <td>{{ $item->adjustment_type }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ optional($item->adjusted_at)->format('d M Y h:i A') }}</td>
                                        <td>{{ $item->reason ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="empty-state">No stock adjustments recorded yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $adjustments->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
