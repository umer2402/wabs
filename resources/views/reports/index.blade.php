@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-title">Reports</div>
            <div class="text-muted">Analyze sales, customers, products, cities, couriers, stock, and profitability.</div>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('reports.export.csv', $reportType) }}">Export CSV</a>
    </div>

    <div class="card card-soft mb-4">
        <div class="card-body">
            <form class="row g-3">
                <div class="col-md-2">
                    <input class="form-control" name="from_date" type="date" value="{{ $filters['from_date'] ?? '' }}">
                </div>
                <div class="col-md-2">
                    <input class="form-control" name="to_date" type="date" value="{{ $filters['to_date'] ?? '' }}">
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
                    <select class="form-select" name="product_id">
                        <option value="">All products</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" @selected(($filters['product_id'] ?? '') == $product->id)>{{ $product->product_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1">
                    <input class="form-control" name="city" placeholder="City" value="{{ $filters['city'] ?? '' }}">
                </div>
                <div class="col-md-1">
                    <button class="btn btn-outline-secondary w-100" type="submit">Go</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @foreach([
            ['Total Orders', $datasets['summary']['total_orders']],
            ['Total Sales', 'Rs. '.number_format($datasets['summary']['total_sales'], 2)],
            ['Pending', $datasets['summary']['pending_orders']],
            ['Delivered', $datasets['summary']['delivered_orders']],
            ['Cancelled', $datasets['summary']['cancelled_orders']],
            ['Returned', $datasets['summary']['returned_orders']],
            ['Profit', 'Rs. '.number_format($datasets['summary']['profit'], 2)],
        ] as [$label, $value])
            <div class="col-md-3">
                <div class="card metric-card">
                    <div class="card-body">
                        <div class="text-muted small">{{ $label }}</div>
                        <div class="h5 mb-0">{{ $value }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="card card-soft mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Monthly Sales Trend</div>
                <div class="card-body chart-shell">
                    <canvas id="monthlySalesChart"></canvas>
                </div>
            </div>

            <div class="card card-soft mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">
                    {{ match($reportType) {
                        'products' => 'Product-wise Sales',
                        'customers' => 'Customer-wise Sales',
                        'low-stock' => 'Low Stock Products',
                        default => 'Daily Sales'
                    } }}
                </div>
                <div class="card-body">
                    @if($reportType === 'products')
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead><tr><th>Product</th><th>Qty</th><th>Sales</th><th>Profit</th></tr></thead>
                                <tbody>
                                    @forelse($datasets['product_sales'] as $row)
                                        <tr><td>{{ $row['product_name'] }}</td><td>{{ $row['quantity'] }}</td><td>Rs. {{ number_format($row['sales'], 2) }}</td><td>Rs. {{ number_format($row['profit'], 2) }}</td></tr>
                                    @empty
                                        <tr><td colspan="4" class="empty-state">No product sales data.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @elseif($reportType === 'customers')
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead><tr><th>Customer</th><th>City</th><th>Orders</th><th>Sales</th></tr></thead>
                                <tbody>
                                    @forelse($datasets['customer_sales'] as $row)
                                        <tr><td>{{ $row['customer_name'] }}</td><td>{{ $row['city'] }}</td><td>{{ $row['orders'] }}</td><td>Rs. {{ number_format($row['sales'], 2) }}</td></tr>
                                    @empty
                                        <tr><td colspan="4" class="empty-state">No customer sales data.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @elseif($reportType === 'low-stock')
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead><tr><th>Product</th><th>Stock</th><th>Alert Level</th></tr></thead>
                                <tbody>
                                    @forelse($datasets['low_stock_products'] as $product)
                                        <tr><td>{{ $product->product_name }}</td><td>{{ $product->stock_quantity }}</td><td>{{ $product->low_stock_alert }}</td></tr>
                                    @empty
                                        <tr><td colspan="3" class="empty-state">No low stock items.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead><tr><th>Date</th><th>Orders</th><th>Sales</th></tr></thead>
                                <tbody>
                                    @forelse($datasets['daily_sales'] as $row)
                                        <tr><td>{{ $row['date'] }}</td><td>{{ $row['orders'] }}</td><td>Rs. {{ number_format($row['sales'], 2) }}</td></tr>
                                    @empty
                                        <tr><td colspan="3" class="empty-state">No daily sales data.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="card card-soft mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Order Status Mix</div>
                <div class="card-body chart-shell">
                    <canvas id="statusMixChart"></canvas>
                </div>
            </div>

            <div class="card card-soft mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">City-wise Orders</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>City</th><th>Orders</th><th>Sales</th></tr></thead>
                            <tbody>
                                @forelse($datasets['city_orders'] as $row)
                                    <tr><td>{{ $row['city'] }}</td><td>{{ $row['orders'] }}</td><td>Rs. {{ number_format($row['sales'], 2) }}</td></tr>
                                @empty
                                    <tr><td colspan="3" class="empty-state">No city data available.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card card-soft">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Courier Performance</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Courier</th><th>Orders</th><th>Delivered</th><th>Returned</th></tr></thead>
                            <tbody>
                                @forelse($datasets['courier_performance'] as $row)
                                    <tr><td>{{ $row['courier'] }}</td><td>{{ $row['orders'] }}</td><td>{{ $row['delivered'] }}</td><td>{{ $row['returned'] }}</td></tr>
                                @empty
                                    <tr><td colspan="4" class="empty-state">No courier data available.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        new Chart(document.getElementById('monthlySalesChart'), {
            type: 'line',
            data: {
                labels: @json($datasets['monthly_sales']->pluck('month')),
                datasets: [{
                    label: 'Sales',
                    data: @json($datasets['monthly_sales']->pluck('sales')),
                    borderColor: '#008283',
                    backgroundColor: 'rgba(0,130,131,0.12)',
                    fill: true
                }]
            }
        });

        new Chart(document.getElementById('statusMixChart'), {
            type: 'pie',
            data: {
                labels: @json($datasets['status_counts']->keys()->values()),
                datasets: [{
                    data: @json($datasets['status_counts']->values()),
                    backgroundColor: ['#008283','#ffc107','#198754','#0d6efd','#20c997','#dc3545','#6f42c1']
                }]
            }
        });
    </script>
@endpush
