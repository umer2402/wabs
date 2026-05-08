@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-title">Super Admin Dashboard</div>
            <div class="text-muted">Platform-wide SaaS performance at a glance.</div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @foreach([
            ['Total Businesses', $stats['total_businesses'], 'fa-city'],
            ['Active Businesses', $stats['active_businesses'], 'fa-building-circle-check'],
            ['Expired Subscriptions', $stats['expired_subscriptions'], 'fa-clock'],
            ['MRR', 'Rs. '.number_format($stats['monthly_recurring_revenue'], 2), 'fa-money-bill-trend-up'],
            ['Total Orders', $stats['total_orders'], 'fa-boxes-stacked'],
        ] as [$label, $value, $icon])
            <div class="col-md-6 col-xl-3">
                <div class="card metric-card h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">{{ $label }}</div>
                            <div class="h4 mb-0">{{ $value }}</div>
                        </div>
                        <div class="icon-wrap badge-soft-primary">
                            <i class="fa-solid {{ $icon }}"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="card card-soft">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Recent Businesses</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Business</th>
                                    <th>Owner</th>
                                    <th>Status</th>
                                    <th>City</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stats['recent_businesses'] as $business)
                                    <tr>
                                        <td>{{ $business->business_name }}</td>
                                        <td>{{ $business->owner_name }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ ucfirst($business->status) }}</span></td>
                                        <td>{{ $business->city }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="empty-state">No businesses created yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card card-soft">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Plan Distribution</div>
                <div class="card-body chart-shell">
                    <canvas id="planChart"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        new Chart(document.getElementById('planChart'), {
            type: 'bar',
            data: {
                labels: @json(collect($stats['plan_wise_subscriptions'])->keys()->values()),
                datasets: [{
                    label: 'Subscriptions',
                    data: @json(collect($stats['plan_wise_subscriptions'])->values()),
                    backgroundColor: '#008283'
                }]
            }
        });
    </script>
@endpush
