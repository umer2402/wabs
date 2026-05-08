@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-title">{{ $customer->customer_name }}</div>
            <div class="text-muted">{{ $customer->whatsapp_number }} | {{ $customer->city ?: 'No city' }}</div>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('customers.edit', $customer) }}">Edit Customer</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-soft">
                <div class="card-body">
                    <div class="mb-3">
                        <div class="text-muted small">Phone</div>
                        <div>{{ $customer->phone ?: 'N/A' }}</div>
                    </div>
                    <div class="mb-3">
                        <div class="text-muted small">Email</div>
                        <div>{{ $customer->email ?: 'N/A' }}</div>
                    </div>
                    <div class="mb-3">
                        <div class="text-muted small">Address</div>
                        <div>{{ $customer->address ?: 'N/A' }}</div>
                    </div>
                    <div class="mb-3">
                        <div class="text-muted small">Total Orders</div>
                        <div>{{ $totalOrders }}</div>
                    </div>
                    <div>
                        <div class="text-muted small">Total Purchase Amount</div>
                        <div>Rs. {{ number_format($totalPurchaseAmount, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card card-soft">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Order History</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($customer->orders as $order)
                                    <tr>
                                        <td><a href="{{ route('orders.show', $order) }}">{{ $order->order_number }}</a></td>
                                        <td><span class="badge bg-light text-dark border">{{ $order->order_status }}</span></td>
                                        <td>Rs. {{ number_format($order->total_amount, 2) }}</td>
                                        <td>{{ optional($order->order_date)->format('d M Y') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="empty-state">No orders found for this customer.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
