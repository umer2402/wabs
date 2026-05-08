<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #111827; font-size: 12px; }
        .header, .totals { width: 100%; margin-bottom: 20px; }
        .header td, .totals td { vertical-align: top; }
        table.items { width: 100%; border-collapse: collapse; }
        table.items th, table.items td { border: 1px solid #d1d5db; padding: 8px; }
        .right { text-align: right; }
        .muted { color: #6b7280; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td>
                <h2>{{ $order->business->business_name }}</h2>
                <div>{{ $order->business->phone }}</div>
                <div>{{ $order->business->address }}</div>
            </td>
            <td class="right">
                <h3>Invoice</h3>
                <div>{{ $order->order_number }}</div>
                <div>{{ optional($order->order_date)->format('d M Y') }}</div>
            </td>
        </tr>
    </table>

    <table class="header">
        <tr>
            <td>
                <div class="muted">Bill To</div>
                <div><strong>{{ $order->customer->customer_name }}</strong></div>
                <div>{{ $order->customer->phone ?: $order->customer->whatsapp_number }}</div>
                <div>{{ $order->shipping_address ?: $order->customer->address }}</div>
            </td>
            <td class="right">
                <div><strong>Order Status:</strong> {{ $order->order_status }}</div>
                <div><strong>Payment Status:</strong> {{ $order->payment_status }}</div>
                <div><strong>Tracking:</strong> {{ $order->tracking_number ?: 'N/A' }}</div>
            </td>
        </tr>
    </table>

    <table class="items">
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

    <table class="totals" style="margin-top: 20px;">
        <tr>
            <td style="width: 60%;"></td>
            <td>
                <div><strong>Subtotal:</strong> Rs. {{ number_format($order->subtotal, 2) }}</div>
                <div><strong>Discount:</strong> Rs. {{ number_format($order->discount, 2) }}</div>
                <div><strong>Delivery:</strong> Rs. {{ number_format($order->delivery_charges, 2) }}</div>
                <div><strong>Total:</strong> Rs. {{ number_format($order->total_amount, 2) }}</div>
                <div><strong>Paid:</strong> Rs. {{ number_format($order->paid_amount, 2) }}</div>
                <div><strong>Remaining:</strong> Rs. {{ number_format($order->remaining_amount, 2) }}</div>
            </td>
        </tr>
    </table>

    @if($order->business->settings?->invoice_footer_text)
        <p class="muted">{{ $order->business->settings->invoice_footer_text }}</p>
    @endif
</body>
</html>
