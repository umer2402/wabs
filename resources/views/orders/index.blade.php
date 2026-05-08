@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-title">Orders</div>
            <div class="text-muted">Manage order flow from customer message to delivery and payment collection.</div>
        </div>
        @if(auth()->user()->hasRole('super_admin', 'business_admin', 'sales_staff'))
            <a class="btn text-white" href="{{ route('orders.create') }}" style="background: #008283;">Create Order</a>
        @endif
    </div>

    <div class="card card-soft">
        <div class="card-body">
            <form class="row g-3 mb-4">
                <div class="col-md-3">
                    <input class="form-control" name="search" placeholder="Order number or customer" value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="col-md-2">
                    <select class="form-select" name="status">
                        <option value="">All statuses</option>
                        @foreach($appConfig['order_statuses'] as $status)
                            <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select" name="customer_id">
                        <option value="">All customers</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(($filters['customer_id'] ?? '') == $customer->id)>{{ $customer->customer_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input class="form-control" name="city" placeholder="City" value="{{ $filters['city'] ?? '' }}">
                </div>
                <div class="col-md-1">
                    <input class="form-control" name="from_date" type="date" value="{{ $filters['from_date'] ?? '' }}">
                </div>
                <div class="col-md-1">
                    <input class="form-control" name="to_date" type="date" value="{{ $filters['to_date'] ?? '' }}">
                </div>
                <div class="col-md-1">
                    <button class="btn btn-outline-secondary w-100" type="submit">Go</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Total</th>
                            <th>Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $order->order_number }}</div>
                                    <div class="text-muted small">{{ $order->creator?->name }}</div>
                                </td>
                                <td>
                                    <div>{{ $order->customer?->customer_name }}</div>
                                    <div class="text-muted small">{{ $order->shipping_city ?: $order->customer?->city }}</div>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $order->order_status }}</span></td>
                                <td><span class="badge bg-light text-dark border">{{ $order->payment_status }}</span></td>
                                <td>Rs. {{ number_format($order->total_amount, 2) }}</td>
                                <td>{{ optional($order->order_date)->format('d M Y') }}</td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('orders.show', $order) }}">View</a>
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('orders.edit', $order) }}">Update</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="empty-state">No orders found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $orders->links() }}
        </div>
    </div>
@endsection
