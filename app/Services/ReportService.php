<?php

namespace App\Services;

use App\Models\Business;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ReportService
{
    public function generate(Business $business, array $filters = []): array
    {
        $orders = $this->filteredOrders($business, $filters)->get();
        $activeOrders = $orders->reject(fn (Order $order) => in_array($order->order_status, ['Cancelled', 'Returned'], true));

        $dailySales = $activeOrders
            ->groupBy(fn (Order $order) => $order->order_date?->format('Y-m-d') ?? 'Unknown')
            ->map(fn (Collection $items, string $date) => [
                'date' => $date,
                'orders' => $items->count(),
                'sales' => (float) $items->sum('total_amount'),
            ])
            ->sortBy('date')
            ->values();

        $monthlySales = $activeOrders
            ->groupBy(fn (Order $order) => $order->order_date?->format('Y-m') ?? 'Unknown')
            ->map(fn (Collection $items, string $month) => [
                'month' => $month,
                'orders' => $items->count(),
                'sales' => (float) $items->sum('total_amount'),
            ])
            ->sortBy('month')
            ->values();

        $productSales = $activeOrders
            ->flatMap->items
            ->groupBy(fn ($item) => $item->product_id ?: $item->product_name)
            ->map(function ($items) {
                $first = $items->first();

                return [
                    'product_name' => $first->product_name,
                    'quantity' => $items->sum('quantity'),
                    'sales' => (float) $items->sum('total'),
                    'profit' => (float) $items->sum(fn ($item) => ($item->price - $item->purchase_price) * $item->quantity),
                ];
            })
            ->sortByDesc('sales')
            ->values();

        $customerSales = $activeOrders
            ->groupBy('customer_id')
            ->map(function ($items) {
                $first = $items->first();

                return [
                    'customer_name' => $first->customer?->customer_name ?? 'Unknown',
                    'city' => $first->customer?->city ?? $first->shipping_city,
                    'orders' => $items->count(),
                    'sales' => (float) $items->sum('total_amount'),
                ];
            })
            ->sortByDesc('sales')
            ->values();

        $cityOrders = $orders
            ->groupBy(fn (Order $order) => $order->shipping_city ?: $order->customer?->city ?: 'Unknown')
            ->map(fn ($items, $city) => [
                'city' => $city,
                'orders' => $items->count(),
                'sales' => (float) $items->sum('total_amount'),
            ])
            ->sortByDesc('orders')
            ->values();

        $staffSales = $activeOrders
            ->groupBy(fn (Order $order) => $order->creator?->name ?? 'Unknown')
            ->map(fn ($items, $staff) => [
                'staff' => $staff,
                'orders' => $items->count(),
                'sales' => (float) $items->sum('total_amount'),
            ])
            ->sortByDesc('sales')
            ->values();

        $courierPerformance = $orders
            ->groupBy(fn (Order $order) => $order->courier?->courier_name ?? 'Unassigned')
            ->map(fn ($items, $courier) => [
                'courier' => $courier,
                'orders' => $items->count(),
                'delivered' => $items->where('order_status', 'Delivered')->count(),
                'returned' => $items->where('order_status', 'Returned')->count(),
            ])
            ->sortByDesc('orders')
            ->values();

        return [
            'filters' => $filters,
            'summary' => [
                'total_orders' => $orders->count(),
                'total_sales' => (float) $activeOrders->sum('total_amount'),
                'pending_orders' => $orders->where('order_status', 'New')->count(),
                'delivered_orders' => $orders->where('order_status', 'Delivered')->count(),
                'cancelled_orders' => $orders->where('order_status', 'Cancelled')->count(),
                'returned_orders' => $orders->where('order_status', 'Returned')->count(),
                'profit' => (float) $activeOrders
                    ->flatMap->items
                    ->sum(fn ($item) => ($item->price - $item->purchase_price) * $item->quantity),
            ],
            'daily_sales' => $dailySales,
            'monthly_sales' => $monthlySales,
            'product_sales' => $productSales,
            'customer_sales' => $customerSales,
            'city_orders' => $cityOrders,
            'staff_sales' => $staffSales,
            'courier_performance' => $courierPerformance,
            'status_counts' => collect(config('womt.order_statuses'))
                ->mapWithKeys(fn ($status) => [$status => $orders->where('order_status', $status)->count()]),
            'low_stock_products' => $business->products()
                ->whereColumn('stock_quantity', '<=', 'low_stock_alert')
                ->orderBy('stock_quantity')
                ->get(),
            'stock_valuation' => [
                'cost_value' => (float) $business->products()->get()->sum(fn ($product) => $product->purchase_price * $product->stock_quantity),
                'sale_value' => (float) $business->products()->get()->sum(fn ($product) => $product->sale_price * $product->stock_quantity),
            ],
            'customer_lifetime_values' => $business->customers()
                ->orderByDesc('lifetime_value')
                ->get(['customer_name', 'city', 'lifetime_value']),
        ];
    }

    private function filteredOrders(Business $business, array $filters): Builder
    {
        $query = Order::query()
            ->where('business_id', $business->id)
            ->with(['customer', 'items.product', 'courier', 'creator']);

        if (! empty($filters['from_date'])) {
            $query->whereDate('order_date', '>=', $filters['from_date']);
        }

        if (! empty($filters['to_date'])) {
            $query->whereDate('order_date', '<=', $filters['to_date']);
        }

        if (! empty($filters['status'])) {
            $query->where('order_status', $filters['status']);
        }

        if (! empty($filters['customer_id'])) {
            $query->where('customer_id', $filters['customer_id']);
        }

        if (! empty($filters['city'])) {
            $query->where('shipping_city', $filters['city']);
        }

        if (! empty($filters['product_id'])) {
            $query->whereHas('items', fn ($itemQuery) => $itemQuery->where('product_id', $filters['product_id']));
        }

        return $query->latest('order_date');
    }
}
