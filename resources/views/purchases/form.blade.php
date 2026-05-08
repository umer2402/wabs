@extends('layouts.app')

@php($purchaseItems = old('items', [['product_id' => '', 'quantity' => 1, 'cost_price' => '']]))

@section('content')
    <div class="page-title mb-3">Record Purchase</div>
    <form action="{{ route('purchases.store') }}" method="POST" class="d-grid gap-4">
        @csrf
        <div class="card card-soft">
            <div class="card-body p-4 row g-3">
                <div class="col-md-4">
                    <label class="form-label">Supplier</label>
                    <select class="form-select" name="supplier_id">
                        <option value="">Select supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>{{ $supplier->supplier_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Reference No</label>
                    <input class="form-control" name="reference_no" value="{{ old('reference_no') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Purchase Date</label>
                    <input class="form-control" name="purchase_date" type="date" value="{{ old('purchase_date', $purchase->purchase_date) }}" required>
                </div>
            </div>
        </div>

        <div class="card card-soft">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <div class="fw-semibold">Purchase Items</div>
                <button class="btn btn-sm btn-outline-secondary" id="addPurchaseRow" type="button">Add Item</button>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table align-middle" id="purchaseItemsTable">
                        <thead><tr><th>Product</th><th>Quantity</th><th>Cost Price</th><th>Total</th><th></th></tr></thead>
                        <tbody>
                            @foreach($purchaseItems as $index => $item)
                                <tr class="purchase-row">
                                    <td>
                                        <select class="form-select" name="items[{{ $index }}][product_id]" required>
                                            <option value="">Select product</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}" @selected(($item['product_id'] ?? '') == $product->id)>{{ $product->product_name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td><input class="form-control qty-input" name="items[{{ $index }}][quantity]" type="number" min="1" value="{{ $item['quantity'] ?? 1 }}" required></td>
                                    <td><input class="form-control cost-input" name="items[{{ $index }}][cost_price]" step="0.01" type="number" min="0" value="{{ $item['cost_price'] ?? '' }}" required></td>
                                    <td class="purchase-line-total">Rs. 0.00</td>
                                    <td><button class="btn btn-sm btn-outline-danger remove-purchase-row" type="button">Remove</button></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="text-end fw-semibold" id="purchaseGrandTotal">Rs. 0.00</div>
            </div>
        </div>

        <div class="card card-soft">
            <div class="card-body p-4">
                <div class="mb-3">
                    <label class="form-label">Notes</label>
                    <textarea class="form-control" name="notes" rows="3">{{ old('notes') }}</textarea>
                </div>
                <button class="btn text-white" style="background: #008283;" type="submit">Save Purchase</button>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        const purchaseTableBody = document.querySelector('#purchaseItemsTable tbody');
        const purchaseGrandTotal = document.getElementById('purchaseGrandTotal');

        const updatePurchaseSummary = () => {
            let total = 0;
            document.querySelectorAll('.purchase-row').forEach((row) => {
                const qty = Number(row.querySelector('.qty-input').value || 0);
                const cost = Number(row.querySelector('.cost-input').value || 0);
                const line = qty * cost;
                row.querySelector('.purchase-line-total').textContent = `Rs. ${line.toFixed(2)}`;
                total += line;
            });
            purchaseGrandTotal.textContent = `Grand Total: Rs. ${total.toFixed(2)}`;
        };

        const bindPurchaseRow = (row) => {
            row.querySelector('.qty-input').addEventListener('input', updatePurchaseSummary);
            row.querySelector('.cost-input').addEventListener('input', updatePurchaseSummary);
            row.querySelector('.remove-purchase-row').addEventListener('click', () => {
                if (purchaseTableBody.querySelectorAll('tr').length > 1) {
                    row.remove();
                    updatePurchaseSummary();
                }
            });
            updatePurchaseSummary();
        };

        document.querySelectorAll('.purchase-row').forEach(bindPurchaseRow);

        document.getElementById('addPurchaseRow').addEventListener('click', () => {
            const index = purchaseTableBody.querySelectorAll('tr').length;
            const row = document.createElement('tr');
            row.className = 'purchase-row';
            row.innerHTML = `
                <td>
                    <select class="form-select" name="items[${index}][product_id]" required>
                        <option value="">Select product</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                        @endforeach
                    </select>
                </td>
                <td><input class="form-control qty-input" name="items[${index}][quantity]" type="number" min="1" value="1" required></td>
                <td><input class="form-control cost-input" name="items[${index}][cost_price]" step="0.01" type="number" min="0" required></td>
                <td class="purchase-line-total">Rs. 0.00</td>
                <td><button class="btn btn-sm btn-outline-danger remove-purchase-row" type="button">Remove</button></td>
            `;
            purchaseTableBody.appendChild(row);
            bindPurchaseRow(row);
        });
    </script>
@endpush
