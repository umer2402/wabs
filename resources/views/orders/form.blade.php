@extends('layouts.app')

@php($formItems = old('items', [['product_id' => '', 'quantity' => 1, 'price' => '']]))
@php(
    $productOptions = $products->map(function ($product) {
        return [
            'id' => $product->id,
            'name' => $product->product_name,
            'price' => $product->sale_price,
            'stock' => $product->stock_quantity,
        ];
    })->values()
)

@section('content')
    <div class="page-title mb-3">Create Order</div>

    <form action="{{ route('orders.store') }}" method="POST" class="d-grid gap-4">
        @csrf

        <div class="card card-soft">
            <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Customer Details</div>
            <div class="card-body p-4 row g-3">
                <div class="col-md-6">
                    <label class="form-label">Existing Customer</label>
                    <select class="form-select" name="customer_id">
                        <option value="">Create new customer instead</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>{{ $customer->customer_name }} - {{ $customer->whatsapp_number }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Order Date</label>
                    <input class="form-control" name="order_date" type="date" value="{{ old('order_date', $order->order_date) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Customer Name</label>
                    <input class="form-control" name="customer_name" value="{{ old('customer_name') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">WhatsApp Number</label>
                    <input class="form-control" name="customer_whatsapp_number" value="{{ old('customer_whatsapp_number') }}" placeholder="03001234567">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phone</label>
                    <input class="form-control" name="customer_phone" value="{{ old('customer_phone') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input class="form-control" name="customer_email" type="email" value="{{ old('customer_email') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">City</label>
                    <input class="form-control" name="customer_city" value="{{ old('customer_city') }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Address</label>
                    <textarea class="form-control" name="customer_address" rows="2">{{ old('customer_address') }}</textarea>
                </div>
            </div>
        </div>

        <div class="card card-soft">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <div class="fw-semibold">Order Items</div>
                <button class="btn btn-sm btn-outline-secondary" id="addItemRow" type="button">Add Item</button>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table align-middle" id="orderItemsTable">
                        <thead>
                            <tr>
                                <th style="min-width: 260px;">Product</th>
                                <th>Stock</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($formItems as $index => $item)
                                <tr class="order-item-row">
                                    <td>
                                        <select class="form-select product-select" name="items[{{ $index }}][product_id]" required>
                                            <option value="">Select product</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}"
                                                        data-price="{{ $product->sale_price }}"
                                                        data-stock="{{ $product->stock_quantity }}"
                                                        @selected(($item['product_id'] ?? '') == $product->id)>
                                                    {{ $product->product_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="stock-label">-</td>
                                    <td><input class="form-control quantity-input" name="items[{{ $index }}][quantity]" type="number" min="1" value="{{ $item['quantity'] ?? 1 }}" required></td>
                                    <td><input class="form-control price-input" name="items[{{ $index }}][price]" step="0.01" type="number" min="0" value="{{ $item['price'] ?? '' }}"></td>
                                    <td class="line-total text-nowrap">Rs. 0.00</td>
                                    <td><button class="btn btn-sm btn-outline-danger remove-item" type="button">Remove</button></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card card-soft">
            <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Order Summary</div>
            <div class="card-body p-4 row g-3">
                <div class="col-md-3">
                    <label class="form-label">Discount</label>
                    <input class="form-control" id="discountInput" name="discount" step="0.01" type="number" min="0" value="{{ old('discount', 0) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Delivery Charges</label>
                    <input class="form-control" id="deliveryInput" name="delivery_charges" step="0.01" type="number" min="0" value="{{ old('delivery_charges', 0) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Paid Amount</label>
                    <input class="form-control" name="paid_amount" step="0.01" type="number" min="0" value="{{ old('paid_amount', 0) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Payment Method</label>
                    <select class="form-select" name="payment_method" required>
                        @foreach($appConfig['payment_methods'] as $method)
                            <option value="{{ $method }}" @selected(old('payment_method', $order->payment_method) === $method)>{{ $method }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Order Status</label>
                    <select class="form-select" name="order_status" required>
                        @foreach($appConfig['order_statuses'] as $status)
                            <option value="{{ $status }}" @selected(old('order_status', $order->order_status) === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Courier</label>
                    <select class="form-select" name="courier_id">
                        <option value="">Select courier</option>
                        @foreach($couriers as $courier)
                            <option value="{{ $courier->id }}" @selected(old('courier_id') == $courier->id)>{{ $courier->courier_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tracking Number</label>
                    <input class="form-control" name="tracking_number" value="{{ old('tracking_number') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Shipping City</label>
                    <input class="form-control" name="shipping_city" value="{{ old('shipping_city') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Shipping Address</label>
                    <input class="form-control" name="shipping_address" value="{{ old('shipping_address') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Customer Note</label>
                    <textarea class="form-control" name="customer_note" rows="3">{{ old('customer_note') }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Admin Note</label>
                    <textarea class="form-control" name="admin_note" rows="3">{{ old('admin_note') }}</textarea>
                </div>

                <div class="col-12">
                    <div class="border rounded-4 p-3 bg-light">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <strong id="subtotalText">Rs. 0.00</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Grand Total</span>
                            <strong id="grandTotalText">Rs. 0.00</strong>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <button class="btn text-white" style="background: #008283;" type="submit">Save Order</button>
                    <a class="btn btn-light" href="{{ route('orders.index') }}">Cancel</a>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        const tableBody = document.querySelector('#orderItemsTable tbody');
        const addButton = document.getElementById('addItemRow');
        const subtotalText = document.getElementById('subtotalText');
        const grandTotalText = document.getElementById('grandTotalText');
        const discountInput = document.getElementById('discountInput');
        const deliveryInput = document.getElementById('deliveryInput');

        const productOptions = @json($productOptions);

        const updateRow = (row) => {
            const select = row.querySelector('.product-select');
            const selected = productOptions.find(item => item.id == select.value);
            const quantityInput = row.querySelector('.quantity-input');
            const priceInput = row.querySelector('.price-input');
            const stockLabel = row.querySelector('.stock-label');
            const totalCell = row.querySelector('.line-total');

            if (selected) {
                stockLabel.textContent = selected.stock;
                if (!priceInput.value) {
                    priceInput.value = selected.price;
                }
                quantityInput.max = selected.stock;
            } else {
                stockLabel.textContent = '-';
            }

            const quantity = Number(quantityInput.value || 0);
            const price = Number(priceInput.value || 0);
            const total = quantity * price;
            totalCell.textContent = `Rs. ${total.toFixed(2)}`;

            updateSummary();
        };

        const updateSummary = () => {
            const totals = [...document.querySelectorAll('.line-total')]
                .reduce((sum, cell) => sum + Number(cell.textContent.replace(/[^\d.]/g, '') || 0), 0);
            const discount = Number(discountInput.value || 0);
            const delivery = Number(deliveryInput.value || 0);
            const grandTotal = totals - discount + delivery;

            subtotalText.textContent = `Rs. ${totals.toFixed(2)}`;
            grandTotalText.textContent = `Rs. ${grandTotal.toFixed(2)}`;
        };

        const bindRow = (row) => {
            row.querySelector('.product-select').addEventListener('change', () => updateRow(row));
            row.querySelector('.quantity-input').addEventListener('input', () => updateRow(row));
            row.querySelector('.price-input').addEventListener('input', () => updateRow(row));
            row.querySelector('.remove-item').addEventListener('click', () => {
                if (tableBody.querySelectorAll('tr').length > 1) {
                    row.remove();
                    updateSummary();
                }
            });
            updateRow(row);
        };

        addButton.addEventListener('click', () => {
            const index = tableBody.querySelectorAll('tr').length;
            const row = document.createElement('tr');
            row.className = 'order-item-row';
            row.innerHTML = `
                <td>
                    <select class="form-select product-select" name="items[${index}][product_id]" required>
                        <option value="">Select product</option>
                        ${productOptions.map(product => `<option value="${product.id}">${product.name}</option>`).join('')}
                    </select>
                </td>
                <td class="stock-label">-</td>
                <td><input class="form-control quantity-input" name="items[${index}][quantity]" type="number" min="1" value="1" required></td>
                <td><input class="form-control price-input" name="items[${index}][price]" step="0.01" type="number" min="0"></td>
                <td class="line-total text-nowrap">Rs. 0.00</td>
                <td><button class="btn btn-sm btn-outline-danger remove-item" type="button">Remove</button></td>
            `;
            tableBody.appendChild(row);
            bindRow(row);
        });

        document.querySelectorAll('.order-item-row').forEach(bindRow);
        discountInput.addEventListener('input', updateSummary);
        deliveryInput.addEventListener('input', updateSummary);
        updateSummary();
    </script>
@endpush
