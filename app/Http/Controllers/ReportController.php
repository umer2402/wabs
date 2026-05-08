<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService,
    ) {
    }

    public function sales(Request $request): View
    {
        return $this->renderReport('sales', $request);
    }

    public function products(Request $request): View
    {
        return $this->renderReport('products', $request);
    }

    public function customers(Request $request): View
    {
        return $this->renderReport('customers', $request);
    }

    public function orders(Request $request): View
    {
        return $this->renderReport('orders', $request);
    }

    public function lowStock(Request $request): View
    {
        return $this->renderReport('low-stock', $request);
    }

    public function exportCsv(Request $request, string $type): StreamedResponse
    {
        $datasets = $this->reportService->generate($this->business(), $request->all());
        $rows = match ($type) {
            'sales' => $datasets['daily_sales']->map(fn ($row) => [$row['date'], $row['orders'], $row['sales']])->all(),
            'products' => $datasets['product_sales']->map(fn ($row) => [$row['product_name'], $row['quantity'], $row['sales'], $row['profit']])->all(),
            'customers' => $datasets['customer_sales']->map(fn ($row) => [$row['customer_name'], $row['city'], $row['orders'], $row['sales']])->all(),
            'orders' => $datasets['status_counts']->map(fn ($count, $status) => [$status, $count])->values()->all(),
            'low-stock' => $datasets['low_stock_products']->map(fn ($product) => [$product->product_name, $product->stock_quantity, $product->low_stock_alert])->all(),
            default => [],
        };

        $headers = match ($type) {
            'sales' => ['Date', 'Orders', 'Sales'],
            'products' => ['Product', 'Quantity', 'Sales', 'Profit'],
            'customers' => ['Customer', 'City', 'Orders', 'Sales'],
            'orders' => ['Status', 'Count'],
            'low-stock' => ['Product', 'Stock', 'Low Stock Alert'],
            default => ['Value'],
        };

        return response()->streamDownload(function () use ($headers, $rows) {
            $handle = fopen('php://output', 'wb');
            fputcsv($handle, $headers);

            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, "{$type}-report.csv");
    }

    private function renderReport(string $type, Request $request): View
    {
        return view('reports.index', [
            'reportType' => $type,
            'datasets' => $this->reportService->generate($this->business(), $request->all()),
            'customers' => Customer::forBusiness($this->business()->id)->orderBy('customer_name')->get(),
            'products' => Product::forBusiness($this->business()->id)->orderBy('product_name')->get(),
            'filters' => $request->only(['from_date', 'to_date', 'status', 'customer_id', 'product_id', 'city']),
        ]);
    }
}
