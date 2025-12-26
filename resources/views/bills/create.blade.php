@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">🧾 Create New Bill</h2>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Bill Form --}}
        <form action="{{ route('bills.store') }}" method="POST">
            @csrf

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Bill No</label>
                    <input type="text" name="bill_no" value="{{ old('bill_no') }}" class="form-control"
                        placeholder="Enter Bill No" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Bill Date</label>
                    <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" class="form-control"
                        required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Customer Name</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" class="form-control"
                        placeholder="Enter Customer Name">
                </div>
            </div>

            {{-- Dynamic Product Items --}}
            <h5 class="mt-4">Bill Items</h5>
            <table class="table table-bordered" id="items-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Amount</th>
                        <th><button type="button" class="btn btn-success btn-sm" id="addItemBtn">+</button></th>
                    </tr>
                </thead>
                <tbody id="items-tbody">
                    {{-- Always start with one empty row --}}
                    <tr>
                        <td>
                            {{-- <select name="items[0][product_id]" class="form-control product-select" required>
                                <option value="">Select Product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                        {{ old('items.0.product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }}
                                    </option>
                                @endforeach
                            </select> --}}
                            <select name="items[0][product_id]" class="form-control product-select" required>
                                <option value="">-- Select product --</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">
                                        {{ $product->name }} @if ($product->sku)
                                            ({{ $product->sku }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="number" name="items[0][qty]" class="form-control qty" min="1"
                                value="{{ old('items.0.qty', 1) }}" required>
                        </td>
                        <td>
                            <input type="number" name="items[0][price]" class="form-control price" min="0"
                                step="0.01" value="{{ old('items.0.price', 0) }}" required>
                        </td>
                        <td>
                            <input type="number" name="items[0][amount]" class="form-control amount"
                                value="{{ old('items.0.amount', 0) }}" readonly>
                        </td>
                        <td>
                            {{-- No remove button for first row --}}
                        </td>
                    </tr>

                    {{-- Add additional rows from old input if they exist --}}
                    @php
                        $oldItems = old('items', []);
                        $itemCount = count($oldItems);
                    @endphp

                    @if ($itemCount > 1)
                        @for ($i = 1; $i < $itemCount; $i++)
                            <tr>
                                <td>
                                    <select name="items[{{ $i }}][product_id]"
                                        class="form-control product-select" required>
                                        <option value="">Select Product</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}"
                                                {{ isset($oldItems[$i]['product_id']) && $oldItems[$i]['product_id'] == $product->id ? 'selected' : '' }}>
                                                {{ $product->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="items[{{ $i }}][qty]" class="form-control qty"
                                        min="1" value="{{ $oldItems[$i]['qty'] ?? 1 }}" required>
                                </td>
                                <td>
                                    <input type="number" name="items[{{ $i }}][price]"
                                        class="form-control price" min="0" step="0.01"
                                        value="{{ $oldItems[$i]['price'] ?? 0 }}" required>
                                </td>
                                <td>
                                    <input type="number" name="items[{{ $i }}][amount]"
                                        class="form-control amount"
                                        value="{{ isset($oldItems[$i]['qty']) && isset($oldItems[$i]['price']) ? $oldItems[$i]['qty'] * $oldItems[$i]['price'] : 0 }}"
                                        readonly>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm removeItemBtn">-</button>
                                </td>
                            </tr>
                        @endfor
                    @endif
                </tbody>
            </table>

            <div class="text-end mb-3">
                <label class="fw-bold me-2">Total:</label>
                <span id="totalAmount">0.00</span>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary">💾 Save Bill</button>
                <a href="{{ route('bills.index') }}" class="btn btn-secondary">← Back</a>
            </div>
        </form>
    </div>

@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Calculate initial itemIndex based on existing rows
            let itemIndex = document.querySelectorAll('#items-tbody tr').length;

            // Add new item row
            document.getElementById('addItemBtn').addEventListener('click', function() {
                let table = document.getElementById('items-tbody');
                let newRow = document.createElement('tr');
                newRow.innerHTML = `
                <td>
                    <select name="items[${itemIndex}][product_id]" class="form-control product-select" required>
                        <option value="">Select Product</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="number" name="items[${itemIndex}][qty]" class="form-control qty" min="1" value="1" required>
                </td>
                <td>
                    <input type="number" name="items[${itemIndex}][price]" class="form-control price" min="0" step="0.01" value="0" required>
                </td>
                <td>
                    <input type="number" name="items[${itemIndex}][amount]" class="form-control amount" value="0" readonly>
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm removeItemBtn">-</button>
                </td>
            `;
                table.appendChild(newRow);
                itemIndex++;
                attachEvents();
                updateAmounts();
            });

            function attachEvents() {
                // Quantity and Price event listeners
                document.querySelectorAll('.qty, .price').forEach(el => {
                    el.addEventListener('input', updateAmounts);
                });

                // Remove button event listeners
                document.querySelectorAll('.removeItemBtn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const rows = document.querySelectorAll('#items-tbody tr');
                        if (rows.length > 1) {
                            this.closest('tr').remove();
                            updateAmounts();
                            reindexRows();
                        } else {
                            alert('At least one item is required.');
                        }
                    });
                });
            }

            function reindexRows() {
                let rows = document.querySelectorAll('#items-tbody tr');
                itemIndex = 0;
                rows.forEach((row) => {
                    // Update all input names with new index
                    row.querySelector('.product-select').name = `items[${itemIndex}][product_id]`;
                    row.querySelector('.qty').name = `items[${itemIndex}][qty]`;
                    row.querySelector('.price').name = `items[${itemIndex}][price]`;
                    row.querySelector('.amount').name = `items[${itemIndex}][amount]`;

                    // Show/hide remove button
                    const removeBtn = row.querySelector('.removeItemBtn');
                    const td = row.querySelector('td:last-child');
                    if (itemIndex === 0) {
                        // First row - ensure no remove button
                        td.innerHTML = '';
                    } else {
                        // Other rows - ensure remove button exists
                        if (!removeBtn) {
                            td.innerHTML =
                                '<button type="button" class="btn btn-danger btn-sm removeItemBtn">-</button>';
                        }
                    }
                    itemIndex++;
                });

                // Re-attach events after reindexing
                attachEvents();
            }

            function updateAmounts() {
                let total = 0;
                document.querySelectorAll('#items-tbody tr').forEach(row => {
                    let qty = parseFloat(row.querySelector('.qty').value) || 0;
                    let price = parseFloat(row.querySelector('.price').value) || 0;
                    let amount = qty * price;

                    let amountInput = row.querySelector('.amount');
                    amountInput.value = amount.toFixed(2);
                    total += amount;
                });
                document.getElementById('totalAmount').innerText = total.toFixed(2);
            }

            // Initialize on page load
            attachEvents();
            updateAmounts();
        });
    </script>
@endsection
