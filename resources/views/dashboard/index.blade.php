@extends('layouts.app')

@section('content')
    @php($summary = $stats['summary'])
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-title">Business Dashboard</div>
            <div class="text-muted">A quick view of orders, sales, stock, and fulfillment progress.</div>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('reports.sales') }}">Reports</a>
            <a class="btn text-white" href="{{ route('orders.create') }}" style="background: #008283;">Create Order</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @foreach([
            ['Today Orders', $summary['today_orders'], 'fa-bag-shopping', 'badge-soft-primary'],
            ['Pending Orders', $summary['pending_orders'], 'fa-hourglass-half', 'badge-soft-warning'],
            ['Confirmed Orders', $summary['confirmed_orders'], 'fa-circle-check', 'badge-soft-success'],
            ['Shipped Orders', $summary['shipped_orders'], 'fa-truck-fast', 'badge-soft-primary'],
            ['Delivered Orders', $summary['delivered_orders'], 'fa-box-open', 'badge-soft-success'],
            ['Cancelled Orders', $summary['cancelled_orders'], 'fa-ban', 'badge-soft-danger'],
            ['Today Sales', 'Rs. '.number_format($summary['today_sales'], 2), 'fa-money-bill-wave', 'badge-soft-success'],
            ['Monthly Sales', 'Rs. '.number_format($summary['monthly_sales'], 2), 'fa-chart-column', 'badge-soft-primary'],
            ['Low Stock', $summary['low_stock_products'], 'fa-triangle-exclamation', 'badge-soft-warning'],
        ] as [$label, $value, $icon, $badge])
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="card metric-card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small mb-1">{{ $label }}</div>
                            <div class="h4 mb-0">{{ $value }}</div>
                        </div>
                        <div class="icon-wrap {{ $badge }}">
                            <i class="fa-solid {{ $icon }}"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card card-soft mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="fw-semibold">Recent Orders</div>
                </div>
                <div class="card-body px-4 pt-0">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Customer</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stats['recent_orders'] as $order)
                                    <tr>
                                        <td><a href="{{ route('orders.show', $order) }}" class="fw-semibold">{{ $order->order_number }}</a></td>
                                        <td>{{ $order->customer?->customer_name }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $order->order_status }}</span></td>
                                        <td>Rs. {{ number_format($order->total_amount, 2) }}</td>
                                        <td>{{ optional($order->order_date)->format('d M Y') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="empty-state">No orders found yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card card-soft">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="fw-semibold">Sales Overview</div>
                </div>
                <div class="card-body chart-shell">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card card-soft mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="fw-semibold">Order Status Mix</div>
                </div>
                <div class="card-body chart-shell">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>

            <div class="card card-soft">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="fw-semibold">Top Selling Products</div>
                </div>
                <div class="card-body">
                    @forelse($stats['top_products'] as $product)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <div class="fw-semibold">{{ $product['product_name'] }}</div>
                                <div class="text-muted small">{{ $product['quantity'] }} items sold</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-semibold">Rs. {{ number_format($product['total'], 2) }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">Top products will appear here once you start selling.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        new Chart(document.getElementById('salesChart'), {
            type: 'line',
            data: {
                labels: @json($stats['sales_chart']['labels']),
                datasets: [{
                    label: 'Sales',
                    data: @json($stats['sales_chart']['values']),
                    borderColor: '#008283',
                    backgroundColor: 'rgba(0,130,131,0.12)',
                    fill: true,
                    tension: 0.35
                }]
            }
        });

        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: @json($stats['status_chart']['labels']),
                datasets: [{
                    data: @json($stats['status_chart']['values']),
                    backgroundColor: ['#008283','#ffc107','#198754','#0d6efd','#20c997','#dc3545','#6f42c1']
                }]
            }
        });
    </script>
@endpush
