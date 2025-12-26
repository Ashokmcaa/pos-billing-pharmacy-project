<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Billing System - India</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }

        .card {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border-radius: 12px;
            overflow: hidden;
        }

        .pos-row {
            transition: all 0.2s ease;
        }

        .pos-row:hover {
            background-color: #f8fafc;
        }

        .success-message {
            animation: fadeInOut 5s ease-in-out;
        }

        @keyframes fadeInOut {

            0%,
            100% {
                opacity: 0;
            }

            10%,
            90% {
                opacity: 1;
            }
        }

        .batch-option {
            display: flex;
            justify-content: space-between;
        }

        .batch-info {
            font-size: 0.75rem;
            color: #6b7280;
        }

        .amount-display {
            font-weight: 600;
            color: #059669;
        }

        .remove-btn {
            transition: all 0.2s ease;
        }

        .remove-btn:hover {
            transform: scale(1.1);
            color: #ef4444;
        }

        .total-display {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            border-radius: 10px;
        }

        .product-select,
        .batch-select,
        .qty-input,
        .rate-input {
            transition: all 0.2s ease;
            border-radius: 6px;
        }

        .product-select:focus,
        .batch-select:focus,
        .qty-input:focus,
        .rate-input:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
            border-color: #6366f1;
        }

        .add-product-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            transition: all 0.3s ease;
        }

        .add-product-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }

        .submit-btn {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            transition: all 0.3s ease;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .error-field {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2);
        }

        .validation-message {
            color: #ef4444;
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }

        .indian-flag-colors {
            background: linear-gradient(135deg, #ff9933 0%, #ffffff 50%, #138808 100%);
        }

        .currency-symbol {
            color: #059669;
            font-weight: 600;
        }

        .stock-warning {
            color: #dc2626;
            font-size: 0.75rem;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .stock-ok {
            color: #059669;
            font-size: 0.75rem;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .insufficient-stock {
            background-color: #fef2f2;
            border-left: 4px solid #ef4444;
        }

        /* Print receipt styles */
        #receipt-content {
            display: none;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            width: 58mm;
            padding: 10px;
            line-height: 1.2;
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 10px;
            border-bottom: 1px dashed #000;
            padding-bottom: 5px;
        }

        .receipt-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }

        .receipt-total {
            border-top: 1px dashed #000;
            padding-top: 5px;
            margin-top: 5px;
            font-weight: bold;
        }

        .receipt-footer {
            text-align: center;
            margin-top: 10px;
            font-size: 10px;
        }

        /* Printer connection status */
        .printer-status {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
            font-size: 14px;
        }

        .printer-connected {
            color: #059669;
        }

        .printer-disconnected {
            color: #dc2626;
        }

        .print-btn {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            transition: all 0.3s ease;
        }

        .print-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.4);
        }

        /* Print styles for receipt */
        @media print {
            body * {
                visibility: hidden;
            }

            #receipt-content,
            #receipt-content * {
                visibility: visible;
            }

            #receipt-content {
                position: absolute;
                left: 0;
                top: 0;
                width: 58mm;
                display: block !important;
            }
        }
    </style>
</head>

<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-8 max-w-6xl">
        <!-- Header with Indian theme -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full indian-flag-colors flex items-center justify-center mr-3">
                        <i class="fas fa-store text-gray-800"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Indian POS System</h1>
                        <p class="text-gray-600 mt-1">Point of Sale System for Indian Retail</p>
                    </div>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <div class="bg-white rounded-lg p-3 shadow-sm">
                    <div class="text-sm text-gray-500">Today's Sales</div>
                    <div class="text-xl font-bold text-green-600"><span class="currency-symbol">₹</span> 85,420.50</div>
                </div>
                <div class="bg-white rounded-lg p-3 shadow-sm">
                    <div class="text-sm text-gray-500">Transactions</div>
                    <div class="text-xl font-bold text-blue-600">42</div>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if (session('success'))
            <div
                class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg success-message flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- Main POS Card -->
        <div class="card bg-white mb-6">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">Create New Sale</h2>
                <p class="text-gray-600 mt-1">Add products to cart and complete the transaction</p>
            </div>

            <form id="pos-form" action="{{ route('sales.pos.store') }}" method="POST">
                @csrf
                <div class="overflow-x-auto">
                    <table class="w-full" id="pos-table">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="py-3 px-4 text-left text-sm font-medium text-gray-700 uppercase tracking-wider">
                                    Product</th>
                                <th
                                    class="py-3 px-4 text-left text-sm font-medium text-gray-700 uppercase tracking-wider">
                                    Batch</th>
                                <th
                                    class="py-3 px-4 text-left text-sm font-medium text-gray-700 uppercase tracking-wider">
                                    Quantity</th>
                                <th
                                    class="py-3 px-4 text-left text-sm font-medium text-gray-700 uppercase tracking-wider">
                                    Rate</th>
                                <th
                                    class="py-3 px-4 text-left text-sm font-medium text-gray-700 uppercase tracking-wider">
                                    Amount</th>
                                <th
                                    class="py-3 px-4 text-left text-sm font-medium text-gray-700 uppercase tracking-wider">
                                    Action</th>
                            </tr>
                        </thead>
                        <tbody id="pos-rows" class="divide-y divide-gray-200">
                            <tr class="pos-row">
                                <td class="py-3 px-4">
                                    <select name="product_id[]"
                                        class="product-select w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        required>
                                        <option value="">-- Select Product --</option>
                                        @foreach ($products as $p)
                                            <option value="{{ $p->id }}" data-rate="{{ $p->selling_price }}">
                                                {{ $p->name }} - ₹{{ number_format($p->selling_price, 2) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="validation-message hidden">Please select a product</div>
                                </td>
                                <td class="py-3 px-4">
                                    <select name="batch_id[]"
                                        class="batch-select w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        required>
                                        <option value="">-- Select Batch --</option>
                                    </select>
                                    <div class="validation-message hidden">Please select a batch</div>
                                    <div class="stock-info hidden"></div>
                                </td>
                                <td class="py-3 px-4">
                                    <input type="number" name="quantity[]"
                                        class="qty-input w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        value="1" min="1" required>
                                    <div class="validation-message hidden">Quantity must be at least 1</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="relative">
                                        <span class="absolute left-3 top-2 text-gray-500">₹</span>
                                        <input type="number" step="0.01" name="rate[]"
                                            class="rate-input w-full p-2 pl-7 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                            value="0" min="0" required>
                                    </div>
                                    <div class="validation-message hidden">Rate must be greater than 0</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="amount-display">₹0.00</div>
                                </td>
                                <td class="py-3 px-4">
                                    <button type="button" class="remove-btn text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="p-6 border-t border-gray-200">
                    <button type="button" id="add-product-btn"
                        class="add-product-btn text-white px-4 py-2 rounded-lg font-medium flex items-center">
                        <i class="fas fa-plus-circle mr-2"></i>
                        Add Product
                    </button>
                </div>

                <div class="p-6 bg-gray-50 border-t border-gray-200">
                    <div class="flex justify-end">
                        <div class="total-display p-6 w-64">
                            <div class="text-lg font-semibold mb-2">Total Amount</div>
                            <div class="text-3xl font-bold">₹<span id="total_amount_display">0.00</span></div>
                            <!-- Hidden input to ensure total_amount is always submitted -->
                            <input type="hidden" name="total_amount" id="total_amount" value="0">
                            <div class="mt-4 pt-4 border-t border-white/30">
                                <button type="submit" id="submit-btn"
                                    class="submit-btn w-full text-white px-4 py-3 rounded-lg font-semibold flex items-center justify-center">
                                    <i class="fas fa-credit-card mr-2"></i>
                                    Complete Sale
                                </button>
                                <!-- Print receipt button -->
                                <button type="button" id="print-receipt-btn"
                                    class="print-btn w-full text-white px-4 py-3 rounded-lg font-semibold flex items-center justify-center mt-2">
                                    <i class="fas fa-receipt mr-2"></i>
                                    Print Receipt
                                </button>
                                <!-- Printer status indicator -->
                                <div id="printer-status" class="printer-status">
                                    <i class="fas fa-print"></i>
                                    <span id="printer-status-text">Click "Print Receipt" to generate receipt</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Popular Products Section -->
        <div class="card bg-white p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Popular Products</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-orange-50 p-4 rounded-lg border border-orange-200 cursor-pointer hover:bg-orange-100 transition-colors product-quick-add"
                    data-product-id="1">
                    <div class="text-sm text-orange-800 font-medium">Wheat Flour (Atta)</div>
                    <div class="text-orange-600 font-bold mt-1">₹45/kg</div>
                </div>
                <div class="bg-green-50 p-4 rounded-lg border border-green-200 cursor-pointer hover:bg-green-100 transition-colors product-quick-add"
                    data-product-id="2">
                    <div class="text-sm text-green-800 font-medium">Basmati Rice</div>
                    <div class="text-green-600 font-bold mt-1">₹90/kg</div>
                </div>
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 cursor-pointer hover:bg-blue-100 transition-colors product-quick-add"
                    data-product-id="3">
                    <div class="text-sm text-blue-800 font-medium">Arhar Dal</div>
                    <div class="text-blue-600 font-bold mt-1">₹120/kg</div>
                </div>
                <div class="bg-purple-50 p-4 rounded-lg border border-purple-200 cursor-pointer hover:bg-purple-100 transition-colors product-quick-add"
                    data-product-id="4">
                    <div class="text-sm text-purple-800 font-medium">Sugar</div>
                    <div class="text-purple-600 font-bold mt-1">₹42/kg</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden receipt content for printing -->
    <div id="receipt-content">
        <div class="receipt-header">
            <h2>INDIAN RETAIL STORE</h2>
            <p>123 Main Street, City</p>
            <p>GSTIN: 12ABCDE1234F1Z5</p>
            <p>Phone: +91 98765 43210</p>
            <p>--------------------------------</p>
            <p>RECEIPT</p>
            <p>Date: <span id="receipt-date"></span></p>
            <p>Time: <span id="receipt-time"></span></p>
            <p>Bill No: <span id="receipt-billno"></span></p>
            <p>--------------------------------</p>
        </div>
        <div id="receipt-items">
            <!-- Items will be populated here -->
        </div>
        <div class="receipt-total">
            <div class="receipt-item">
                <span>Total:</span>
                <span id="receipt-total-amount">₹0.00</span>
            </div>
        </div>
        <div class="receipt-footer">
            <p>Thank you for your purchase!</p>
            <p>Please visit again</p>
            <p>--------------------------------</p>
        </div>
    </div>

    @php
        $productsForJs = $products
            ->mapWithKeys(function ($p) {
                return [
                    $p->id => [
                        'selling_price' => $p->selling_price,
                        'batches' => $p->batches
                            ->map(function ($b) {
                                return [
                                    'id' => $b->id,
                                    'batch_no' => $b->batch_no,
                                    'expiry_date' => $b->expiry_date ? (string) $b->expiry_date : null,
                                    'stock' => $b->stock,
                                    'selling_price' => $b->selling_price ?? null,
                                ];
                            })
                            ->toArray(),
                    ],
                ];
            })
            ->toArray();
    @endphp

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const productsData = @json($productsForJs);
            const tbody = document.getElementById('pos-rows');
            const form = document.getElementById('pos-form');
            const submitBtn = document.getElementById('submit-btn');
            const printReceiptBtn = document.getElementById('print-receipt-btn');
            const printerStatus = document.getElementById('printer-status');
            const printerStatusText = document.getElementById('printer-status-text');

            // Track selected batches to prevent duplicate selections
            const selectedBatches = new Set();

            // Bill number counter
            let billCounter = parseInt(localStorage.getItem('billCounter')) || 1001;

            // Format number to Indian currency format
            function formatIndianCurrency(amount) {
                const parts = amount.toFixed(2).split(".");
                parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                return parts.join(".");
            }

            function updateAmounts() {
                let total = 0;
                let hasValidRows = false;

                document.querySelectorAll('.pos-row').forEach(row => {
                    const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
                    const rate = parseFloat(row.querySelector('.rate-input').value) || 0;
                    const amount = qty * rate;

                    // Check if this row has valid data
                    const productSelected = row.querySelector('.product-select').value !== '';
                    const batchSelected = row.querySelector('.batch-select').value !== '';
                    const validQty = qty > 0;
                    const validRate = rate > 0;

                    if (productSelected && batchSelected && validQty && validRate) {
                        hasValidRows = true;
                        total += amount;
                    }

                    row.querySelector('.amount-display').innerText = '₹' + formatIndianCurrency(amount);
                });

                // Update both display and hidden input
                document.getElementById('total_amount_display').innerText = formatIndianCurrency(total);
                document.getElementById('total_amount').value = total.toFixed(2);

                return hasValidRows;
            }

            function checkStock(row) {
                const batchSelect = row.querySelector('.batch-select');
                const qtyInput = row.querySelector('.qty-input');
                const stockInfo = row.querySelector('.stock-info');

                const selectedBatchId = batchSelect.value;
                const quantity = parseInt(qtyInput.value) || 0;

                if (!selectedBatchId) {
                    stockInfo.classList.add('hidden');
                    return true;
                }

                // Find the batch data
                let batchData = null;
                for (const productId in productsData) {
                    const product = productsData[productId];
                    const batch = product.batches.find(b => b.id == selectedBatchId);
                    if (batch) {
                        batchData = batch;
                        break;
                    }
                }

                if (!batchData) {
                    stockInfo.classList.add('hidden');
                    return true;
                }

                const availableStock = batchData.stock;

                if (quantity > availableStock) {
                    // Insufficient stock
                    stockInfo.innerHTML = `<div class="stock-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        Insufficient stock! Available: ${availableStock}
                    </div>`;
                    stockInfo.classList.remove('hidden');
                    row.classList.add('insufficient-stock');
                    return false;
                } else {
                    // Sufficient stock
                    stockInfo.innerHTML = `<div class="stock-ok">
                        <i class="fas fa-check-circle"></i>
                        Stock available: ${availableStock}
                    </div>`;
                    stockInfo.classList.remove('hidden');
                    row.classList.remove('insufficient-stock');
                    return true;
                }
            }

            function validateRow(row) {
                let isValid = true;

                // Validate product selection
                const productSelect = row.querySelector('.product-select');
                const productValidation = row.querySelector('.product-select').nextElementSibling;
                if (productSelect.value === '') {
                    productSelect.classList.add('error-field');
                    productValidation.classList.remove('hidden');
                    isValid = false;
                } else {
                    productSelect.classList.remove('error-field');
                    productValidation.classList.add('hidden');
                }

                // Validate batch selection
                const batchSelect = row.querySelector('.batch-select');
                const batchValidation = batchSelect.nextElementSibling;
                if (batchSelect.value === '') {
                    batchSelect.classList.add('error-field');
                    batchValidation.classList.remove('hidden');
                    isValid = false;
                } else {
                    batchSelect.classList.remove('error-field');
                    batchValidation.classList.add('hidden');
                }

                // Validate quantity
                const qtyInput = row.querySelector('.qty-input');
                const qtyValidation = qtyInput.nextElementSibling;
                if (qtyInput.value === '' || parseFloat(qtyInput.value) < 1) {
                    qtyInput.classList.add('error-field');
                    qtyValidation.classList.remove('hidden');
                    isValid = false;
                } else {
                    qtyInput.classList.remove('error-field');
                    qtyValidation.classList.add('hidden');
                }

                // Validate rate
                const rateInput = row.querySelector('.rate-input');
                const rateValidation = rateInput.parentElement.nextElementSibling;
                if (rateInput.value === '' || parseFloat(rateInput.value) <= 0) {
                    rateInput.classList.add('error-field');
                    rateValidation.classList.remove('hidden');
                    isValid = false;
                } else {
                    rateInput.classList.remove('error-field');
                    rateValidation.classList.add('hidden');
                }

                // Check stock availability
                const stockValid = checkStock(row);
                if (!stockValid) {
                    isValid = false;
                }

                return isValid;
            }

            function populateBatches(productId, batchSelect, rateInput) {
                batchSelect.innerHTML = '<option value="">-- Select Batch --</option>';
                if (!productId || !productsData[productId]) return;

                const batches = productsData[productId].batches || [];

                // Set default rate from product
                if (productsData[productId].selling_price !== undefined) {
                    rateInput.value = productsData[productId].selling_price;
                }

                // Populate batch options
                batches.forEach(b => {
                    // Only show batches that are not already selected in other rows
                    if (!selectedBatches.has(b.id.toString())) {
                        const opt = document.createElement('option');
                        opt.value = b.id;

                        const expiryText = b.expiry_date ? `Expiry: ${b.expiry_date}` : 'No expiry';
                        opt.innerHTML = `
                            <div class="batch-option">
                                <span>${b.batch_no}</span>
                                <span class="batch-info">${expiryText} | Stock: ${b.stock}</span>
                            </div>
                        `;

                        if (b.selling_price !== null) opt.dataset.sellingPrice = b.selling_price;
                        batchSelect.appendChild(opt);
                    }
                });

                // Trigger validation after population
                validateRow(batchSelect.closest('.pos-row'));
            }

            function bindRow(row) {
                const prod = row.querySelector('.product-select');
                const batch = row.querySelector('.batch-select');
                const qty = row.querySelector('.qty-input');
                const rate = row.querySelector('.rate-input');
                const remove = row.querySelector('.remove-btn');

                // Store the currently selected batch for this row
                let currentBatchId = '';

                prod.addEventListener('change', function() {
                    // Remove previous batch from selected set
                    if (currentBatchId) {
                        selectedBatches.delete(currentBatchId);
                        currentBatchId = '';
                    }

                    populateBatches(this.value, batch, rate);
                    updateAmounts();
                    validateRow(row);
                });

                batch.addEventListener('change', function() {
                    // Remove previous batch from selected set
                    if (currentBatchId) {
                        selectedBatches.delete(currentBatchId);
                        currentBatchId = '';
                    }

                    // Add new batch to selected set
                    if (this.value) {
                        selectedBatches.add(this.value);
                        currentBatchId = this.value;
                    }

                    const sel = this.selectedOptions[0];
                    if (sel && sel.dataset.sellingPrice !== undefined) {
                        rate.value = sel.dataset.sellingPrice;
                    }
                    updateAmounts();
                    validateRow(row);
                });

                qty.addEventListener('input', function() {
                    updateAmounts();
                    validateRow(row);
                });

                rate.addEventListener('input', function() {
                    updateAmounts();
                    validateRow(row);
                });

                remove.addEventListener('click', function() {
                    if (document.querySelectorAll('.pos-row').length > 1) {
                        // Remove batch from selected set
                        if (currentBatchId) {
                            selectedBatches.delete(currentBatchId);
                        }
                        row.remove();
                        updateAmounts();
                    } else {
                        alert('At least one product is required');
                    }
                });
            }

            // Form submission handler
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                let allValid = true;
                let hasValidRows = false;
                let stockErrors = [];

                // Validate all rows
                document.querySelectorAll('.pos-row').forEach((row, index) => {
                    const isValid = validateRow(row);
                    if (!isValid) allValid = false;

                    // Check if this row has valid data for total calculation
                    const productSelected = row.querySelector('.product-select').value !== '';
                    const batchSelected = row.querySelector('.batch-select').value !== '';
                    const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
                    const rate = parseFloat(row.querySelector('.rate-input').value) || 0;

                    if (productSelected && batchSelected && qty > 0 && rate > 0) {
                        hasValidRows = true;
                    }

                    // Check for stock issues
                    const batchSelect = row.querySelector('.batch-select');
                    const qtyInput = row.querySelector('.qty-input');
                    const selectedBatchId = batchSelect.value;
                    const quantity = parseInt(qtyInput.value) || 0;

                    if (selectedBatchId) {
                        let batchData = null;
                        for (const productId in productsData) {
                            const product = productsData[productId];
                            const batch = product.batches.find(b => b.id == selectedBatchId);
                            if (batch) {
                                batchData = batch;
                                break;
                            }
                        }

                        if (batchData && quantity > batchData.stock) {
                            stockErrors.push(
                                `Insufficient stock in batch ${batchData.batch_no}. Available: ${batchData.stock}, Requested: ${quantity}`
                            );
                        }
                    }
                });

                // Ensure we have at least one valid row and total amount is positive
                const totalAmount = parseFloat(document.getElementById('total_amount').value) || 0;

                if (!allValid) {
                    alert('Please fix all validation errors before submitting.');
                    return;
                }

                if (!hasValidRows) {
                    alert('Please add at least one valid product to complete the sale.');
                    return;
                }

                if (totalAmount <= 0) {
                    alert('Total amount must be greater than zero.');
                    return;
                }

                // Check for stock errors
                if (stockErrors.length > 0) {
                    alert('Stock issues found:\n\n' + stockErrors.join('\n'));
                    return;
                }

                // If all validations pass, submit the form
                this.submit();
            });

            // Quick add products
            document.querySelectorAll('.product-quick-add').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.getAttribute('data-product-id');

                    // Find the first empty row or add a new one
                    let emptyRow = null;
                    document.querySelectorAll('.pos-row').forEach(row => {
                        if (row.querySelector('.product-select').value === '') {
                            emptyRow = row;
                        }
                    });

                    if (!emptyRow) {
                        document.getElementById('add-product-btn').click();
                        const rows = document.querySelectorAll('.pos-row');
                        emptyRow = rows[rows.length - 1];
                    }

                    // Set the product
                    const productSelect = emptyRow.querySelector('.product-select');
                    productSelect.value = productId;

                    // Trigger change to populate batches
                    const event = new Event('change');
                    productSelect.dispatchEvent(event);

                    // Focus on quantity field
                    emptyRow.querySelector('.qty-input').focus();
                });
            });

            // Initialize existing rows
            document.querySelectorAll('.pos-row').forEach(bindRow);

            // Add new product row
            document.getElementById('add-product-btn').addEventListener('click', function() {
                const proto = tbody.querySelector('.pos-row');
                const clone = proto.cloneNode(true);

                // Reset values
                clone.querySelector('.product-select').value = '';
                clone.querySelector('.batch-select').innerHTML =
                    '<option value="">-- Select Batch --</option>';
                clone.querySelector('.qty-input').value = 1;
                clone.querySelector('.rate-input').value = 0;
                clone.querySelector('.amount-display').innerText = '₹0.00';
                clone.querySelector('.stock-info').classList.add('hidden');
                clone.classList.remove('insufficient-stock');

                // Hide validation messages
                clone.querySelectorAll('.validation-message').forEach(msg => {
                    msg.classList.add('hidden');
                });

                // Remove error classes
                clone.querySelectorAll('.error-field').forEach(field => {
                    field.classList.remove('error-field');
                });

                tbody.appendChild(clone);
                bindRow(clone);
            });

            // Thermal printer functionality
            function generateReceiptContent() {
                const now = new Date();
                const dateStr = now.toLocaleDateString('en-IN');
                const timeStr = now.toLocaleTimeString('en-IN', {
                    hour: '2-digit',
                    minute: '2-digit'
                });

                // Increment and save bill counter
                billCounter++;
                localStorage.setItem('billCounter', billCounter);

                document.getElementById('receipt-date').textContent = dateStr;
                document.getElementById('receipt-time').textContent = timeStr;
                document.getElementById('receipt-billno').textContent = billCounter;

                const receiptItems = document.getElementById('receipt-items');
                receiptItems.innerHTML = '';

                let total = 0;

                document.querySelectorAll('.pos-row').forEach(row => {
                    const productSelect = row.querySelector('.product-select');
                    const qtyInput = row.querySelector('.qty-input');
                    const rateInput = row.querySelector('.rate-input');

                    if (productSelect.value && qtyInput.value && rateInput.value) {
                        const productName = productSelect.selectedOptions[0].text.split(' - ')[0];
                        const quantity = parseFloat(qtyInput.value);
                        const rate = parseFloat(rateInput.value);
                        const amount = quantity * rate;
                        total += amount;

                        const itemDiv = document.createElement('div');
                        itemDiv.className = 'receipt-item';
                        itemDiv.innerHTML = `
                            <div>${productName}</div>
                            <div>${quantity} x ₹${rate.toFixed(2)}</div>
                            <div>₹${amount.toFixed(2)}</div>
                        `;
                        receiptItems.appendChild(itemDiv);
                    }
                });

                document.getElementById('receipt-total-amount').textContent = `₹${total.toFixed(2)}`;
            }

            function printReceipt() {
                generateReceiptContent();

                // Show receipt content
                const receiptContent = document.getElementById('receipt-content');
                receiptContent.style.display = 'block';

                // Update printer status
                printerStatus.className = 'printer-status printer-connected';
                printerStatusText.textContent = 'Printing receipt...';

                // Use browser print functionality
                window.print();

                // Hide receipt content after printing
                setTimeout(() => {
                    receiptContent.style.display = 'none';
                    printerStatusText.textContent = 'Receipt printed successfully';
                }, 1000);
            }

            // Add event listener for print receipt button
            printReceiptBtn.addEventListener('click', function() {
                // Validate that we have at least one product
                let hasProducts = false;
                document.querySelectorAll('.pos-row').forEach(row => {
                    const productSelect = row.querySelector('.product-select');
                    if (productSelect.value) {
                        hasProducts = true;
                    }
                });

                if (!hasProducts) {
                    alert('Please add at least one product before printing a receipt.');
                    return;
                }

                printReceipt();
            });

            // Initial calculation
            updateAmounts();
        });

        document.getElementById('total_amount_display').innerText = formatIndianCurrency(total);
        document.getElementById('total_amount').value = total.toFixed(2);
    </script>
</body>

</html>
