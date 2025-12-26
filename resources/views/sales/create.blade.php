@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Create New Sale</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('sales.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="invoice_no" class="form-label">Invoice No</label>
                <input type="text" name="invoice_no" id="invoice_no" class="form-control" value="{{ old('invoice_no') }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="total_amount" class="form-label">Total Amount</label>
                <input type="number" name="total_amount" id="total_amount" step="0.01" class="form-control"
                    value="{{ old('total_amount') }}" required>
            </div>

            <div class="mb-3">
                <label for="tax" class="form-label">Tax</label>
                <input type="number" name="tax" id="tax" step="0.01" class="form-control"
                    value="{{ old('tax', 0) }}">
            </div>

            <div class="mb-3">
                <label for="discount" class="form-label">Discount</label>
                <input type="number" name="discount" id="discount" step="0.01" class="form-control"
                    value="{{ old('discount', 0) }}">
            </div>

            <div class="mb-3">
                <label for="paid_amount" class="form-label">Paid Amount</label>
                <input type="number" name="paid_amount" id="paid_amount" step="0.01" class="form-control"
                    value="{{ old('paid_amount', 0) }}">
            </div>

            <hr>
            <h4>Sale Items</h4>

            <div id="items-container">
                <div class="sale-item mb-2">
                    <div class="row">
                        <div class="col">
                            <select name="product_id[]" class="form-control" required>
                                <option value="">Select Product</option>
                                @if ($products && $products->count())
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col">
                            {{-- <input type="number" name="quantity[]" placeholder="Quantity" class="form-control"
                                min="1" value="1" required> --}}
                            <input type="number" name="quantity[]" value="1" required>

                        </div>
                        <div class="col">
                            {{-- <input type="number" name="rate[]" placeholder="Rate" class="form-control" step="0.01"
                                value="0" required> --}}
                            {{-- <input type="number" name="rate[]" placeholder="Rate" class="form-control" step="0.01"
                                value="0" required> --}}
                            <input type="number" name="rate[]" value="0" step="0.01" required>


                        </div>
                        <div class="col">
                            <input type="number" name="amount[]" placeholder="Amount" class="form-control" step="0.01"
                                readonly>
                        </div>
                        <div class="col">
                            <button type="button" class="btn btn-danger remove-item">Remove</button>
                        </div>
                    </div>
                </div>
            </div>

            <button type="button" id="add-item" class="btn btn-secondary mb-3">Add Item</button>

            <br>
            <button type="submit" class="btn btn-primary">Save Sale</button>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('items-container');
            const addBtn = document.getElementById('add-item');

            // Add new sale item row
            addBtn.addEventListener('click', function() {
                const newItem = container.querySelector('.sale-item').cloneNode(true);
                newItem.querySelectorAll('input, select').forEach(input => input.value = input.tagName ===
                    'SELECT' ? '' : (input.name === 'quantity[]' ? 1 : 0));
                container.appendChild(newItem);
            });

            // Remove sale item row
            container.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-item')) {
                    const items = container.querySelectorAll('.sale-item');
                    if (items.length > 1) {
                        e.target.closest('.sale-item').remove();
                    } else {
                        alert('At least one sale item is required.');
                    }
                }
            });

            // Auto calculate amount = quantity * rate
            container.addEventListener('input', function(e) {
                if (e.target.name.includes('quantity') || e.target.name.includes('rate')) {
                    const row = e.target.closest('.sale-item');
                    const qty = parseFloat(row.querySelector('input[name="quantity[]"]').value) || 0;
                    const rate = parseFloat(row.querySelector('input[name="rate[]"]').value) || 0;
                    row.querySelector('input[name="amount[]"]').value = (qty * rate).toFixed(2);
                }
            });
        });
    </script>
@endsection
