@extends('layouts.app')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-soft">
                <div class="card-body p-4">
                    <div class="page-title mb-3">Subscription Payment</div>
                    <form action="{{ route('admin.subscription-payments.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                        @csrf
                        <div class="col-12">
                            <select class="form-select" name="business_id" required>
                                <option value="">Select business</option>
                                @foreach($businesses as $business)
                                    <option value="{{ $business->id }}">{{ $business->business_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <select class="form-select" name="plan_id" required>
                                <option value="">Select plan</option>
                                @foreach($plans as $plan)
                                    <option value="{{ $plan->id }}">{{ $plan->plan_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12"><input class="form-control" name="amount" step="0.01" type="number" placeholder="Amount" required></div>
                        <div class="col-12"><input class="form-control" name="payment_method" placeholder="Payment method" required></div>
                        <div class="col-12"><input class="form-control" name="transaction_id" placeholder="Transaction ID"></div>
                        <div class="col-12"><input class="form-control" name="screenshot" type="file"></div>
                        <div class="col-12">
                            <select class="form-select" name="status">
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                        <div class="col-12"><textarea class="form-control" name="notes" rows="3" placeholder="Notes"></textarea></div>
                        <div class="col-12"><button class="btn text-white" style="background: #008283;" type="submit">Save Payment</button></div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card card-soft">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Subscription Payments</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Business</th><th>Plan</th><th>Amount</th><th>Status</th><th>Approved By</th></tr></thead>
                            <tbody>
                                @forelse($payments as $item)
                                    <tr>
                                        <td>{{ $item->business?->business_name }}</td>
                                        <td>{{ $item->plan?->plan_name }}</td>
                                        <td>Rs. {{ number_format($item->amount, 2) }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ ucfirst($item->status) }}</span></td>
                                        <td>{{ $item->approver?->name ?: 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="empty-state">No subscription payments found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $payments->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
