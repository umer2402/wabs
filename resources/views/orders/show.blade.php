@extends('layouts.app')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-title">{{ $order->order_number }}</div>
            <div class="text-muted">{{ $order->customer?->customer_name }} | {{ optional($order->order_date)->format('d M Y') }}</div>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('orders.invoice', $order) }}">Print Invoice</a>
            <a class="btn btn-outline-secondary" href="{{ route('orders.invoice.pdf', $order) }}">Download PDF</a>
            <a class="btn text-white" href="{{ route('orders.edit', $order) }}" style="background: #008283;">Update Order</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card card-soft mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Order Items</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Price</th>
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
                    </div>
                    <div class="row justify-content-end">
                        <div class="col-md-5">
                            <div class="d-flex justify-content-between py-2 border-bottom"><span>Subtotal</span><strong>Rs. {{ number_format($order->subtotal, 2) }}</strong></div>
                            <div class="d-flex justify-content-between py-2 border-bottom"><span>Discount</span><strong>Rs. {{ number_format($order->discount, 2) }}</strong></div>
                            <div class="d-flex justify-content-between py-2 border-bottom"><span>Delivery Charges</span><strong>Rs. {{ number_format($order->delivery_charges, 2) }}</strong></div>
                            <div class="d-flex justify-content-between py-2"><span>Total</span><strong>Rs. {{ number_format($order->total_amount, 2) }}</strong></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-soft mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Status History</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>From</th>
                                    <th>To</th>
                                    <th>By</th>
                                    <th>Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($order->statusHistories as $history)
                                    <tr>
                                        <td>{{ $history->created_at->format('d M Y h:i A') }}</td>
                                        <td>{{ $history->old_status ?: 'N/A' }}</td>
                                        <td>{{ $history->new_status }}</td>
                                        <td>{{ $history->changedBy?->name ?: 'System' }}</td>
                                        <td>{{ $history->note ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="empty-state">No status history available.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card card-soft mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Order Summary</div>
                <div class="card-body">
                    <div class="mb-3"><div class="text-muted small">Order Status</div><div>{{ $order->order_status }}</div></div>
                    <div class="mb-3"><div class="text-muted small">Payment Status</div><div>{{ $order->payment_status }}</div></div>
                    <div class="mb-3"><div class="text-muted small">Payment Method</div><div>{{ $order->payment_method }}</div></div>
                    <div class="mb-3"><div class="text-muted small">Paid Amount</div><div>Rs. {{ number_format($order->paid_amount, 2) }}</div></div>
                    <div class="mb-3"><div class="text-muted small">Remaining Amount</div><div>Rs. {{ number_format($order->remaining_amount, 2) }}</div></div>
                    <div class="mb-3"><div class="text-muted small">Courier</div><div>{{ $order->courier?->courier_name ?: 'Unassigned' }}</div></div>
                    <div class="mb-3"><div class="text-muted small">Tracking Number</div><div>{{ $order->tracking_number ?: 'N/A' }}</div></div>
                    @if($order->tracking_link)
                        <a class="btn btn-sm btn-outline-secondary" href="{{ $order->tracking_link }}" target="_blank">Open Tracking Link</a>
                    @endif
                </div>
            </div>

            <div class="card card-soft mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Record Payment</div>
                <div class="card-body">
                    <form action="{{ route('orders.payments.store', $order) }}" method="POST" enctype="multipart/form-data" class="row g-3">
                        @csrf
                        <div class="col-12">
                            <label class="form-label">Payment Method</label>
                            <select class="form-select" name="payment_method">
                                @foreach($appConfig['payment_methods'] as $method)
                                    <option value="{{ $method }}">{{ $method }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Amount</label>
                            <input class="form-control" name="amount" step="0.01" type="number" min="0.01" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Transaction ID</label>
                            <input class="form-control" name="transaction_id">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Payment Proof</label>
                            <input class="form-control" name="payment_proof" type="file">
                        </div>
                        <div class="col-12">
                            <button class="btn btn-outline-secondary w-100" type="submit">Save Payment</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card card-soft">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Send WhatsApp Message</div>
                <div class="card-body">
                    <form action="{{ route('orders.whatsapp', $order) }}" method="GET" class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Template</label>
                            <select class="form-select" name="template_id">
                                <option value="">Auto-select template</option>
                                @foreach($templates as $template)
                                    <option value="{{ $template->id }}">{{ $template->template_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Custom Message (optional)</label>
                            <textarea class="form-control" name="message" rows="4"></textarea>
                        </div>
                        <div class="col-12">
                            <button class="btn text-white w-100" style="background: #008283;" type="submit">Open WhatsApp</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
