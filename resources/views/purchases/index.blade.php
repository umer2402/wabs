@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-title">Purchases</div>
            <div class="text-muted">Add incoming stock and keep purchase history for inventory control.</div>
        </div>
        <a class="btn text-white" href="{{ route('purchases.create') }}" style="background: #008283;">Record Purchase</a>
    </div>

    <div class="card card-soft">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Reference</th><th>Supplier</th><th>Date</th><th>Total</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @forelse($purchases as $purchase)
                            <tr>
                                <td>{{ $purchase->reference_no ?: 'N/A' }}</td>
                                <td>{{ $purchase->supplier?->supplier_name ?: 'N/A' }}</td>
                                <td>{{ optional($purchase->purchase_date)->format('d M Y') }}</td>
                                <td>Rs. {{ number_format($purchase->total_amount, 2) }}</td>
                                <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="{{ route('purchases.show', $purchase) }}">View</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty-state">No purchases recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $purchases->links() }}
        </div>
    </div>
@endsection
