<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $order->order_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <h2 class="mb-1">{{ $order->business->business_name }}</h2>
                        <div>{{ $order->business->phone }}</div>
                        <div>{{ $order->business->address }}</div>
                    </div>
                    <div class="text-end">
                        <h4 class="mb-1">Invoice</h4>
                        <div>{{ $order->order_number }}</div>
                        <div>{{ optional($order->order_date)->format('d M Y') }}</div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="text-muted small">Bill To</div>
                        <div class="fw-semibold">{{ $order->customer->customer_name }}</div>
                        <div>{{ $order->customer->phone ?: $order->customer->whatsapp_number }}</div>
                        <div>{{ $order->shipping_address ?: $order->customer->address }}</div>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <div><strong>Order Status:</strong> {{ $order->order_status }}</div>
                        <div><strong>Payment Status:</strong> {{ $order->payment_status }}</div>
                        <div><strong>Tracking:</strong> {{ $order->tracking_number ?: 'N/A' }}</div>
                    </div>
                </div>

                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>Rs. {{ number_format($item->price, 2) }}</td>
                                <td>Rs. {{ number_format($item->total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="row justify-content-end">
                    <div class="col-md-4">
                        <div class="d-flex justify-content-between py-2 border-bottom"><span>Subtotal</span><span>Rs. {{ number_format($order->subtotal, 2) }}</span></div>
                        <div class="d-flex justify-content-between py-2 border-bottom"><span>Discount</span><span>Rs. {{ number_format($order->discount, 2) }}</span></div>
                        <div class="d-flex justify-content-between py-2 border-bottom"><span>Delivery Charges</span><span>Rs. {{ number_format($order->delivery_charges, 2) }}</span></div>
                        <div class="d-flex justify-content-between py-2 border-bottom"><strong>Grand Total</strong><strong>Rs. {{ number_format($order->total_amount, 2) }}</strong></div>
                        <div class="d-flex justify-content-between py-2 border-bottom"><span>Paid Amount</span><span>Rs. {{ number_format($order->paid_amount, 2) }}</span></div>
                        <div class="d-flex justify-content-between py-2"><span>Remaining</span><span>Rs. {{ number_format($order->remaining_amount, 2) }}</span></div>
                    </div>
                </div>

                @if($order->business->settings?->invoice_footer_text)
                    <div class="mt-4 text-muted">{{ $order->business->settings->invoice_footer_text }}</div>
                @endif
            </div>
        </div>
        <div class="mt-3">
            <button class="btn btn-outline-secondary" onclick="window.print()">Print</button>
            <a class="btn btn-outline-secondary" href="{{ route('orders.invoice.pdf', $order) }}">Download PDF</a>
        </div>
    </div>
</body>
</html>
