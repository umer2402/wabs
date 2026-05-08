@extends('layouts.app')

@section('content')
    <div class="page-title mb-3">Purchase Details</div>
    <div class="card card-soft">
        <div class="card-body">
            <div class="row g-4 mb-4">
                <div class="col-md-3"><div class="text-muted small">Reference</div><div>{{ $purchase->reference_no ?: 'N/A' }}</div></div>
                <div class="col-md-3"><div class="text-muted small">Supplier</div><div>{{ $purchase->supplier?->supplier_name ?: 'N/A' }}</div></div>
                <div class="col-md-3"><div class="text-muted small">Date</div><div>{{ optional($purchase->purchase_date)->format('d M Y') }}</div></div>
                <div class="col-md-3"><div class="text-muted small">Total</div><div>Rs. {{ number_format($purchase->total_amount, 2) }}</div></div>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Product</th><th>Qty</th><th>Cost</th><th>Total</th></tr></thead>
                    <tbody>
                        @foreach($purchase->items as $item)
                            <tr><td>{{ $item->product_name }}</td><td>{{ $item->quantity }}</td><td>Rs. {{ number_format($item->cost_price, 2) }}</td><td>Rs. {{ number_format($item->total, 2) }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
