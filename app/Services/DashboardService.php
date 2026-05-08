<?php

namespace App\Services;

use App\Models\Business;
use App\Models\Order;

class DashboardService
{
    public function forBusiness(Business $business): array
    {
        $timezone = $business->timezone ?: config('app.timezone');
        $today = now($timezone)->toDateString();
        $orders = $business->orders()
            ->with(['customer', 'items.product', 'creator'])
            ->latest('order_date')
            ->get();

        $salesOrders = $orders->reject(fn (Order $order) => in_array($order->order_status, ['Cancelled', 'Returned'], true));
        $todayOrders = $orders->filter(fn (Order $order) => $order->order_date?->toDateString() === $today);

        $statusCounts = collect(config('womt.order_statuses'))
            ->mapWithKeys(fn (string $status) => [$status => $orders->where('order_status', $status)->count()]);

        $topProducts = $salesOrders
            ->flatMap->items
            ->groupBy(fn ($item) => $item->product_id ?: $item->product_name)
            ->map(function ($items) {
                $first = $items->first();

                return [
                    'product_name' => $first->product_name,
                    'quantity' => $items->sum('quantity'),
                    'total' => (float) $items->sum('total'),
                ];
            })
            ->sortByDesc('quantity')
            ->take(5)
            ->values();

        $salesChart = collect(range(6, 0))
            ->map(function (int $offset) use ($salesOrders, $timezone) {
                $date = now($timezone)->subDays($offset)->toDateString();

                return [
                    'label' => now($timezone)->subDays($offset)->format('d M'),
                    'total' => (float) $salesOrders
                        ->filter(fn (Order $order) => $order->order_date?->toDateString() === $date)
                        ->sum('total_amount'),
                ];
            })
            ->values();

        return [
            'summary' => [
                'today_orders' => $todayOrders->count(),
                'pending_orders' => $orders->where('order_status', 'New')->count(),
                'confirmed_orders' => $orders->where('order_status', 'Confirmed')->count(),
                'shipped_orders' => $orders->where('order_status', 'Shipped')->count(),
                'delivered_orders' => $orders->where('order_status', 'Delivered')->count(),
                'cancelled_orders' => $orders->where('order_status', 'Cancelled')->count(),
                'today_sales' => (float) $todayOrders
                    ->reject(fn (Order $order) => in_array($order->order_status, ['Cancelled', 'Returned'], true))
                    ->sum('total_amount'),
                'monthly_sales' => (float) $salesOrders
                    ->filter(fn (Order $order) => $order->order_date?->isCurrentMonth())
                    ->sum('total_amount'),
                'low_stock_products' => $business->products()
                    ->whereColumn('stock_quantity', '<=', 'low_stock_alert')
                    ->count(),
            ],
            'recent_orders' => $orders->take(8),
            'top_products' => $topProducts,
            'status_chart' => [
                'labels' => $statusCounts->keys()->values()->all(),
                'values' => $statusCounts->values()->all(),
            ],
            'sales_chart' => [
                'labels' => $salesChart->pluck('label')->all(),
                'values' => $salesChart->pluck('total')->all(),
            ],
        ];
    }

    public function forSuperAdmin(): array
    {
        $businesses = \App\Models\Business::with('currentSubscription.plan')->latest()->get();
        $subscriptions = \App\Models\Subscription::with('plan', 'business')->get();

        return [
            'total_businesses' => $businesses->count(),
            'active_businesses' => $businesses->where('status', 'active')->count(),
            'expired_subscriptions' => $subscriptions->filter(fn ($subscription) => $subscription->end_date?->isPast())->count(),
            'monthly_recurring_revenue' => (float) $subscriptions
                ->filter(fn ($subscription) => $subscription->status === 'active')
                ->sum(fn ($subscription) => (float) ($subscription->plan?->monthly_price ?? 0)),
            'total_orders' => \App\Models\Order::count(),
            'recent_businesses' => $businesses->take(8),
            'plan_wise_subscriptions' => $subscriptions
                ->groupBy(fn ($subscription) => $subscription->plan?->plan_name ?? 'Unknown')
                ->map->count(),
        ];
    }
}
