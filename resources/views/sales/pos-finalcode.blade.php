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

        .gst-breakdown {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 1rem;
        }

        .invoice-preview {
            max-height: 500px;
            overflow-y: auto;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1.5rem;
            background: white;
        }

        .modal-overlay {
            background-color: rgba(0, 0, 0, 0.5);
        }

        .print-btn {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            transition: all 0.3s ease;
        }

        .print-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.4);
        }

        .preview-btn {
            background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);
            transition: all 0.3s ease;
        }

        .preview-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(236, 72, 153, 0.4);
        }

        /* Professional GST Invoice Styles */
        .gst-invoice {
            width: 210mm;
            min-height: 297mm;
            padding: 10mm;
            margin: 10mm auto;
            background: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.2;
            color: #000;
            background-color: #ffffff;
        }

        .invoice-header {
            text-align: center;
            padding-bottom: 8px;
            margin-bottom: 12px;
            border-bottom: 1px solid #000;
        }

        .invoice-header h1 {
            font-size: 20px;
            font-weight: bold;
            color: #000;
            margin-bottom: 4px;
            letter-spacing: 0.5px;
        }

        .invoice-header p {
            font-size: 10px;
            color: #000;
            margin: 1px 0;
        }

        .customer-details {
            margin-bottom: 10px;
            padding: 6px;
            border: 1px solid #000;
            border-radius: 2px;
            font-size: 10px;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0;
            font-size: 9px;
        }

        .invoice-table th {
            background-color: #f0f0f0;
            color: #000;
            padding: 4px 2px;
            text-align: left;
            border: 1px solid #000;
            font-weight: bold;
            font-size: 9px;
        }

        .invoice-table td {
            padding: 3px 2px;
            border: 1px solid #000;
            vertical-align: top;
            font-size: 9px;
        }

        .invoice-totals {
            width: 200px;
            margin-left: auto;
            margin-top: 12px;
            font-size: 10px;
        }

        .invoice-footer {
            margin-top: 15px;
            padding-top: 8px;
            border-top: 1px solid #000;
            color: #000;
            font-size: 9px;
            text-align: center;
        }

        .duplicate-label {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #f0f0f0;
            color: #000;
            padding: 3px 10px;
            border: 1px solid #000;
            border-radius: 2px;
            font-weight: bold;
            font-size: 10px;
            transform: rotate(0deg);
        }

        .invoice-number {
            position: absolute;
            top: 15px;
            left: 15px;
            font-weight: bold;
            color: #000;
            font-size: 10px;
        }

        .gst-amounts {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5px;
            margin-top: 8px;
        }

        .gst-amount-item {
            display: flex;
            justify-content: space-between;
            padding: 2px 0;
            font-size: 10px;
        }

        /* Print styles for GST invoice */
        @media print {
            body * {
                visibility: hidden;
            }

            .gst-invoice,
            .gst-invoice * {
                visibility: visible;
            }

            .gst-invoice {
                position: absolute;
                left: 0;
                top: 0;
                width: 210mm;
                min-height: 297mm;
                margin: 0;
                padding: 10mm;
                box-shadow: none;
                background: white !important;
            }

            .no-print {
                display: none !important;
            }
        }

        /* Thermal Receipt Styles */
        .receipt-header,
        .receipt-footer {
            text-align: center;
            margin-bottom: 8px;
        }

        .receipt-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }

        .unit-display {
            min-width: 60px;
            padding: 8px 4px;
            background-color: #f3f4f6;
            border-radius: 4px;
            text-align: center;
            font-weight: 500;
            color: #374151;
        }
    </style>
</head>

<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-8 max-w-7xl">
        <!-- Header with Indian theme -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full indian-flag-colors flex items-center justify-center mr-3">
                        <i class="fas fa-store text-gray-800"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">GOVINIX SOFTWARE SOLUTIONS POS BILL</h1>
                        <p class="text-gray-600 mt-1">Point of Sale System with GST Calculation</p>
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
                class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                </div>
                @if (session('last_sale_id'))
                    <div class="flex space-x-2">
                        <a href="{{ route('sales.invoice.pdf', ['saleId' => session('last_sale_id')]) }}"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm flex items-center">
                            <i class="fas fa-download mr-1"></i>Download PDF
                        </a>
                        <a href="{{ route('sales.invoice.print', ['saleId' => session('last_sale_id')]) }}"
                            target="_blank"
                            class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm flex items-center">
                            <i class="fas fa-print mr-1"></i>Print Invoice
                        </a>
                    </div>
                @endif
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
                <h2 class="text-xl font-semibold text-gray-800">Create New Sale (With GST)</h2>
                <p class="text-gray-600 mt-1">Add products to cart with automatic GST calculation</p>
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
                                    Unit</th>
                                <th
                                    class="py-3 px-4 text-left text-sm font-medium text-gray-700 uppercase tracking-wider">
                                    Batch</th>
                                <th
                                    class="py-3 px-4 text-left text-sm font-medium text-gray-700 uppercase tracking-wider">
                                    Quantity</th>
                                <th
                                    class="py-3 px-4 text-left text-sm font-medium text-gray-700 uppercase tracking-wider">
                                    Rate (₹)</th>
                                <th
                                    class="py-3 px-4 text-left text-sm font-medium text-gray-700 uppercase tracking-wider">
                                    Amount (₹)</th>
                                <th
                                    class="py-3 px-4 text-left text-sm font-medium text-gray-700 uppercase tracking-wider">
                                    Action</th>
                            </tr>
                        </thead>
                        <tbody id="pos-rows" class="divide-y divide-gray-200">
                            <!-- Rows will be dynamically added -->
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

                <!-- GST Calculation and Total Section -->
                <div class="p-6 bg-gray-50 border-t border-gray-200">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- GST Breakdown -->
                        <div class="gst-breakdown">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">GST Breakdown</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Subtotal:</span>
                                    <span class="font-semibold text-lg">₹<span id="subtotal_display">0.00</span></span>
                                    <input type="hidden" name="subtotal" id="subtotal" value="0">
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">CGST (2.5%):</span>
                                    <span class="font-semibold text-blue-600">₹<span
                                            id="cgst_amount_display">0.00</span></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">SGST (2.5%):</span>
                                    <span class="font-semibold text-blue-600">₹<span
                                            id="sgst_amount_display">0.00</span></span>
                                </div>
                                <div class="flex justify-between items-center border-t border-gray-300 pt-3 mt-2">
                                    <span class="text-xl font-bold text-gray-800">Total Amount:</span>
                                    <span class="text-xl font-bold text-green-600">₹<span
                                            id="total_amount_display">0.00</span></span>
                                    <input type="hidden" name="total_amount" id="total_amount" value="0">
                                </div>
                            </div>

                            <!-- Additional Fields -->
                            <div class="mt-6 space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Discount:</span>
                                    <div class="relative w-32">
                                        <span class="absolute left-3 top-2 text-gray-500">₹</span>
                                        <input type="number" name="discount" id="discount" value="0"
                                            min="0" step="0.01"
                                            class="w-full p-2 pl-7 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Paid Amount:</span>
                                    <div class="relative w-32">
                                        <span class="absolute left-3 top-2 text-gray-500">₹</span>
                                        <input type="number" name="paid_amount" id="paid_amount" value="0"
                                            min="0" step="0.01"
                                            class="w-full p-2 pl-7 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="total-display p-6 flex flex-col justify-between">
                            <div>
                                <div class="text-lg font-semibold mb-2 text-white">Complete Sale</div>
                                <div class="text-2xl font-bold text-white mb-4">₹<span
                                        id="final_total_display">0.00</span></div>
                            </div>
                            <div class="space-y-3">
                                <button type="submit" id="submit-btn"
                                    class="submit-btn w-full text-white px-4 py-3 rounded-lg font-semibold flex items-center justify-center">
                                    <i class="fas fa-credit-card mr-2"></i>
                                    Complete Sale & Generate Invoice
                                </button>

                                <button type="button" id="preview-invoice-btn"
                                    class="preview-btn w-full text-white px-4 py-3 rounded-lg font-semibold flex items-center justify-center">
                                    <i class="fas fa-eye mr-2"></i>
                                    Preview GST Invoice
                                </button>

                                <button type="button" id="print-receipt-btn"
                                    class="print-btn w-full text-white px-4 py-3 rounded-lg font-semibold flex items-center justify-center">
                                    <i class="fas fa-receipt mr-2"></i>
                                    Print Thermal Receipt
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Popular Products Section -->
        <div class="card bg-white p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Popular Products</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach ($products->take(6) as $product)
                    <div class="bg-orange-50 p-4 rounded-lg border border-orange-200 cursor-pointer hover:bg-orange-100 transition-colors product-quick-add"
                        data-product-id="{{ $product->id }}" data-product-name="{{ $product->name }}"
                        data-product-price="{{ $product->selling_price }}"
                        data-product-unit="{{ $product->unit ?? 'PCS' }}">
                        <div class="text-sm text-orange-800 font-medium truncate">{{ $product->name }}</div>
                        <div class="text-orange-600 font-bold mt-1">₹{{ number_format($product->selling_price, 2) }}
                        </div>
                        <div class="text-xs text-orange-500 mt-1">{{ $product->unit ?? 'PCS' }} | Stock:
                            {{ $product->stock }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- GST Invoice Preview Modal -->
    <div id="invoice-preview-modal" class="fixed inset-0 modal-overlay hidden items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg w-full max-w-4xl max-h-screen overflow-auto">
            <div class="p-4 border-b flex justify-between items-center sticky top-0 bg-white">
                <h3 class="text-lg font-semibold">GST Invoice Preview</h3>
                <div class="flex space-x-2">
                    <button type="button" id="print-a4-btn"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded flex items-center">
                        <i class="fas fa-print mr-2"></i>Print Invoice
                    </button>
                    <button type="button" id="close-preview-modal"
                        class="text-gray-500 hover:text-gray-700 bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded">
                        <i class="fas fa-times mr-2"></i>Close
                    </button>
                </div>
            </div>
            <div class="p-6" id="invoice-preview-content">
                <!-- GST invoice preview will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Thermal Receipt Content -->
    <div id="receipt-content" class="hidden">
        <div class="receipt-header">
            <h2>AYUSH HEALTH CARE</h2>
            <p>Shop No. 3, Society No. 5, Chawl No. 6, Lauji Pada, Avitsish Nagar, Kandivali (West), Mumbai - 400 067
            </p>
            <p>Mobile: 98196-46965 / 9320945925</p>
            <p>Email: ayushhealthcare2014@rediffmail.com</p>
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
                <span>Subtotal:</span>
                <span id="receipt-subtotal">₹0.00</span>
            </div>
            <div class="receipt-item">
                <span>CGST (2.5%):</span>
                <span id="receipt-cgst">₹0.00</span>
            </div>
            <div class="receipt-item">
                <span>SGST (2.5%):</span>
                <span id="receipt-sgst">₹0.00</span>
            </div>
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
                        'name' => $p->name,
                        'selling_price' => $p->selling_price,
                        'stock' => $p->stock,
                        'unit' => $p->unit ?? 'PCS',
                        'hsn_code' => $p->hsn_code ?? 'N/A',
                        'gst_rate' => $p->gst_rate ?? 5,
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
            const previewInvoiceBtn = document.getElementById('preview-invoice-btn');
            const printA4Btn = document.getElementById('print-a4-btn');
            const closePreviewModal = document.getElementById('close-preview-modal');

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
                let subtotal = 0;
                let hasValidRows = false;

                document.querySelectorAll('.pos-row').forEach(row => {
                    const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
                    const rate = parseFloat(row.querySelector('.rate-input').value) || 0;
                    const amount = qty * rate;

                    const productSelected = row.querySelector('.product-select').value !== '';
                    const batchSelected = row.querySelector('.batch-select').value !== '';
                    const validQty = qty > 0;
                    const validRate = rate > 0;

                    if (productSelected && batchSelected && validQty && validRate) {
                        hasValidRows = true;
                        subtotal += amount;
                    }

                    row.querySelector('.amount-display').innerText = '₹' + formatIndianCurrency(amount);
                });

                // Calculate GST separately for CGST and SGST
                const cgst_rate = 2.5;
                const sgst_rate = 2.5;
                const cgst_amount = (subtotal * cgst_rate) / 100;
                const sgst_amount = (subtotal * sgst_rate) / 100;
                const total_amount = subtotal + cgst_amount + sgst_amount;

                // Get discount and paid amount
                const discount = parseFloat(document.getElementById('discount').value) || 0;
                const paid_amount = parseFloat(document.getElementById('paid_amount').value) || total_amount -
                    discount;

                // Update displays
                document.getElementById('subtotal_display').innerText = formatIndianCurrency(subtotal);
                document.getElementById('subtotal').value = subtotal.toFixed(2);
                document.getElementById('cgst_amount_display').innerText = formatIndianCurrency(cgst_amount);
                document.getElementById('sgst_amount_display').innerText = formatIndianCurrency(sgst_amount);
                document.getElementById('total_amount_display').innerText = formatIndianCurrency(total_amount);
                document.getElementById('total_amount').value = total_amount.toFixed(2);
                document.getElementById('final_total_display').innerText = formatIndianCurrency(total_amount -
                    discount);

                // Update paid amount if not manually set
                if (document.getElementById('paid_amount').value === '0') {
                    document.getElementById('paid_amount').value = (total_amount - discount).toFixed(2);
                }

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

            function createNewRow() {
                const row = document.createElement('tr');
                row.className = 'pos-row';
                row.innerHTML = `
                    <td class="py-3 px-4">
                        <select name="product_id[]" class="product-select w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="">-- Select Product --</option>
                            @foreach ($products as $p)
                                <option value="{{ $p->id }}"
                                        data-rate="{{ $p->selling_price }}"
                                        data-hsn="{{ $p->hsn_code ?? 'N/A' }}"
                                        data-gst="{{ $p->gst_rate ?? 5 }}"
                                        data-unit="{{ $p->unit ?? 'PCS' }}">
                                    {{ $p->name }} - ₹{{ number_format($p->selling_price, 2) }} ({{ $p->unit ?? 'PCS' }})
                                </option>
                            @endforeach
                        </select>
                        <div class="validation-message hidden">Please select a product</div>
                    </td>
                    <td class="py-3 px-4">
                        <div class="unit-display text-sm text-gray-600">--</div>
                        <input type="hidden" name="unit[]" class="unit-input" value="">
                    </td>
                    <td class="py-3 px-4">
                        <select name="batch_id[]" class="batch-select w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="">-- Select Batch --</option>
                        </select>
                        <div class="validation-message hidden">Please select a batch</div>
                        <div class="stock-info hidden"></div>
                    </td>
                    <td class="py-3 px-4">
                        <div class="flex items-center">
                            <input type="number" name="quantity[]" class="qty-input w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="1" min="1" required>
                            <span class="ml-2 text-sm text-gray-500 unit-label">--</span>
                        </div>
                        <div class="validation-message hidden">Quantity must be at least 1</div>
                    </td>
                    <td class="py-3 px-4">
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500">₹</span>
                            <input type="number" step="0.01" name="rate[]" class="rate-input w-full p-2 pl-7 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="0" min="0" required>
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
                `;
                return row;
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

                    // Update unit display
                    const selectedOption = this.selectedOptions[0];
                    if (selectedOption) {
                        const unit = selectedOption.dataset.unit || 'PCS';
                        row.querySelector('.unit-display').textContent = unit;
                        row.querySelector('.unit-input').value = unit;
                        row.querySelector('.unit-label').textContent = unit;
                    }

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
                    const productName = this.getAttribute('data-product-name');
                    const productPrice = this.getAttribute('data-product-price');
                    const productUnit = this.getAttribute('data-product-unit');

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

                    // Trigger change to populate batches and set unit
                    const event = new Event('change');
                    productSelect.dispatchEvent(event);

                    // Focus on quantity field
                    emptyRow.querySelector('.qty-input').focus();
                });
            });

            // Add new product row
            document.getElementById('add-product-btn').addEventListener('click', function() {
                const newRow = createNewRow();
                tbody.appendChild(newRow);
                bindRow(newRow);
                updateAmounts();
            });

            // Discount and Paid Amount listeners
            document.getElementById('discount').addEventListener('input', updateAmounts);
            document.getElementById('paid_amount').addEventListener('input', updateAmounts);

            // GST Invoice Preview
            previewInvoiceBtn.addEventListener('click', function() {
                generateGSTInvoicePreview();
                document.getElementById('invoice-preview-modal').classList.remove('hidden');
            });

            closePreviewModal.addEventListener('click', function() {
                document.getElementById('invoice-preview-modal').classList.add('hidden');
            });

            printA4Btn.addEventListener('click', function() {
                window.print();
            });

            function generateGSTInvoicePreview() {
                const now = new Date();
                const dateStr = now.toLocaleDateString('en-IN');
                const timeStr = now.toLocaleTimeString('en-IN', {
                    hour: '2-digit',
                    minute: '2-digit'
                });

                // Increment and save bill counter
                billCounter++;
                localStorage.setItem('billCounter', billCounter);

                let itemsHtml = '';
                let subtotal = 0;
                let itemIndex = 1;

                document.querySelectorAll('.pos-row').forEach(row => {
                    const productSelect = row.querySelector('.product-select');
                    const batchSelect = row.querySelector('.batch-select');
                    const qtyInput = row.querySelector('.qty-input');
                    const rateInput = row.querySelector('.rate-input');
                    const unitInput = row.querySelector('.unit-input');

                    if (productSelect.value && batchSelect.value) {
                        const productName = productSelect.selectedOptions[0].text.split(' - ')[0];
                        const quantity = parseFloat(qtyInput.value);
                        const rate = parseFloat(rateInput.value);
                        const unit = unitInput.value || 'PCS';
                        const amount = quantity * rate;
                        subtotal += amount;

                        // Get product details
                        const hsnCode = productSelect.selectedOptions[0].dataset.hsn || 'N/A';
                        const gstRate = productSelect.selectedOptions[0].dataset.gst || 5;

                        // Get batch details
                        const selectedBatchId = batchSelect.value;
                        let batchNo = '';
                        let expiryDate = '';

                        for (const productId in productsData) {
                            const product = productsData[productId];
                            const batch = product.batches.find(b => b.id == selectedBatchId);
                            if (batch) {
                                batchNo = batch.batch_no;
                                expiryDate = batch.expiry_date ? batch.expiry_date.split('-').reverse()
                                    .join('/') : 'N/A';
                                break;
                            }
                        }

                        itemsHtml += `
                            <tr>
                                <td>${itemIndex++}</td>
                                <td>${productName} (${unit})</td>
                                <td>${batchNo}</td>
                                <td>${expiryDate}</td>
                                <td>${quantity} ${unit}</td>
                                <td>${gstRate}%</td>
                                <td>${hsnCode}</td>
                                <td>${rate.toFixed(2)}</td>
                                <td>${amount.toFixed(2)}</td>
                            </tr>
                        `;
                    }
                });

                // Calculate GST separately
                const cgst_rate = 2.5;
                const sgst_rate = 2.5;
                const cgst_amount = (subtotal * cgst_rate) / 100;
                const sgst_amount = (subtotal * sgst_rate) / 100;
                const total_gst = cgst_amount + sgst_amount;
                const total_amount = subtotal + total_gst;
                const discount = parseFloat(document.getElementById('discount').value) || 0;
                const paid_amount = parseFloat(document.getElementById('paid_amount').value) || total_amount -
                    discount;

                const previewHtml = `
                    <div class="gst-invoice" style="background-color: #ffffff; color: #000000; font-family: Arial, sans-serif;">
                        <div class="duplicate-label">DUPLICATE</div>
                        <div class="invoice-number">${billCounter}</div>

                        <div class="invoice-header">
                            <h1 style="font-size: 20px; font-weight: bold; color: #000; margin-bottom: 4px;">AYUSH HEALTH CARE</h1>
                            <p style="font-size: 10px; color: #000; margin: 1px 0;">Shop No. 3, Society No. 5, Chawl No. 6, Lauji Pada, Avitsish Nagar, Kandivali (West), Mumbai - 400 067</p>
                            <p style="font-size: 10px; color: #000; margin: 1px 0;">Mobile: 98196-46965 / 9320945925 | Email: ayushhealthcare2014@rediffmail.com / cpkaushal@rediffmail.com</p>
                            <p style="margin-top: 6px; font-weight: bold; font-size: 12px; color: #000;">GST INVOICE</p>
                        </div>

                        <div class="customer-details">
                            <p style="font-weight: bold; font-size: 10px; margin: 1px 0;">M/s: ABUL SCIENTIFIC & SURGICALS (TANJ NADU)</p>
                            <p style="font-size: 10px; margin: 1px 0;">10/80, BRACHAKULAM MAIN ROAD, BOOTHARANDI</p>
                            <p style="font-size: 10px; margin: 1px 0;">NAGRICOLI, KANYAKUMARI</p>
                            <p style="font-size: 10px; margin: 1px 0;">GST: 33PKCP8413611Z1 | D.L.: TN/TNS/20/00699</p>
                        </div>

                        <div style="display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 10px;">
                            <div><strong>CH. NO.:</strong> ${billCounter}</div>
                            <div><strong>Date:</strong> ${dateStr}</div>
                        </div>

                        <table class="invoice-table">
                            <thead>
                                <tr>
                                    <th>SR</th>
                                    <th>PRODUCT DESCRIPTION</th>
                                    <th>BATCH</th>
                                    <th>EXP. DT.</th>
                                    <th>QTY</th>
                                    <th>GST%</th>
                                    <th>HSN</th>
                                    <th>RATE</th>
                                    <th>AMOUNT</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${itemsHtml}
                            </tbody>
                        </table>

                        <div class="invoice-totals">
                            <div style="display: flex; justify-content: space-between; padding: 3px 0; border-bottom: 1px solid #000;">
                                <span style="font-weight: bold;">GROSS TOTAL:</span>
                                <span style="font-weight: bold;">₹${subtotal.toFixed(2)}</span>
                            </div>

                            <div class="gst-amounts">
                                <div class="gst-amount-item">
                                    <span>CGST (2.5%):</span>
                                    <span>₹${cgst_amount.toFixed(2)}</span>
                                </div>
                                <div class="gst-amount-item">
                                    <span>SGST (2.5%):</span>
                                    <span>₹${sgst_amount.toFixed(2)}</span>
                                </div>
                            </div>

                            ${discount > 0 ? `
                                            <div style="display: flex; justify-content: space-between; padding: 3px 0;">
                                                <span>DISCOUNT:</span>
                                                <span>-₹${discount.toFixed(2)}</span>
                                            </div>
                                        ` : ''}

                            <div style="display: flex; justify-content: space-between; padding: 4px 0; border-top: 2px solid #000; font-weight: bold; font-size: 11px;">
                                <span>TOTAL:</span>
                                <span>₹${(total_amount - discount).toFixed(2)}</span>
                            </div>
                        </div>

                        <div class="invoice-footer">
                            <p style="text-align: center; margin-bottom: 6px; font-weight: bold;">
                                <strong>PAN No.: AGBPV4931A | D.L.No.: 208 MH-MZ7-177925 / 21B MH-MZ7-177926 | DL: 06/12/26</strong>
                            </p>
                            <p style="text-align: center;">This is a computer generated invoice</p>
                        </div>
                    </div>
                `;

                document.getElementById('invoice-preview-content').innerHTML = previewHtml;
            }

            // Thermal Receipt Printing
            printReceiptBtn.addEventListener('click', function() {
                generateThermalReceipt();
                printThermalReceipt();
            });

            function generateThermalReceipt() {
                const now = new Date();
                const dateStr = now.toLocaleDateString('en-IN');
                const timeStr = now.toLocaleTimeString('en-IN', {
                    hour: '2-digit',
                    minute: '2-digit'
                });

                document.getElementById('receipt-date').textContent = dateStr;
                document.getElementById('receipt-time').textContent = timeStr;
                document.getElementById('receipt-billno').textContent = billCounter;

                const receiptItems = document.getElementById('receipt-items');
                receiptItems.innerHTML = '';

                let subtotal = 0;
                let itemCount = 0;

                document.querySelectorAll('.pos-row').forEach(row => {
                    const productSelect = row.querySelector('.product-select');
                    const batchSelect = row.querySelector('.batch-select');
                    const qtyInput = row.querySelector('.qty-input');
                    const rateInput = row.querySelector('.rate-input');
                    const unitInput = row.querySelector('.unit-input');

                    if (productSelect.value && batchSelect.value && qtyInput.value && rateInput.value) {
                        const productName = productSelect.selectedOptions[0].text.split(' - ')[0];
                        const quantity = parseFloat(qtyInput.value);
                        const rate = parseFloat(rateInput.value);
                        const unit = unitInput.value || 'PCS';
                        const amount = quantity * rate;
                        subtotal += amount;
                        itemCount++;

                        // Get batch details
                        const selectedBatchId = batchSelect.value;
                        let batchNo = '';
                        let expiryDate = '';

                        for (const productId in productsData) {
                            const product = productsData[productId];
                            const batch = product.batches.find(b => b.id == selectedBatchId);
                            if (batch) {
                                batchNo = batch.batch_no;
                                expiryDate = batch.expiry_date ? batch.expiry_date.split('-').reverse()
                                    .join('/') : 'N/A';
                                break;
                            }
                        }

                        const itemDiv = document.createElement('div');
                        itemDiv.className = 'receipt-item';
                        itemDiv.innerHTML = `
                            <div>${productName.substring(0, 20)} (${unit})</div>
                            <div>${quantity} ${unit} x ₹${rate.toFixed(2)}</div>
                            <div>₹${amount.toFixed(2)}</div>
                        `;
                        receiptItems.appendChild(itemDiv);

                        // Add batch and expiry information
                        const batchDiv = document.createElement('div');
                        batchDiv.className = 'receipt-item';
                        batchDiv.style.fontSize = '10px';
                        batchDiv.style.color = '#666';
                        batchDiv.innerHTML = `
                            <div>Batch: ${batchNo}</div>
                            <div>Expiry: ${expiryDate}</div>
                        `;
                        receiptItems.appendChild(batchDiv);

                        // Add separator
                        const separator = document.createElement('div');
                        separator.innerHTML =
                            '<div style="border-bottom: 1px dashed #ccc; margin: 5px 0;"></div>';
                        receiptItems.appendChild(separator);
                    }
                });

                // Calculate GST separately for receipt
                const cgst_amount = (subtotal * 2.5) / 100;
                const sgst_amount = (subtotal * 2.5) / 100;
                const total_amount = subtotal + cgst_amount + sgst_amount;

                document.getElementById('receipt-subtotal').textContent = `₹${subtotal.toFixed(2)}`;
                document.getElementById('receipt-cgst').textContent = `₹${cgst_amount.toFixed(2)}`;
                document.getElementById('receipt-sgst').textContent = `₹${sgst_amount.toFixed(2)}`;
                document.getElementById('receipt-total-amount').textContent = `₹${total_amount.toFixed(2)}`;
            }

            function printThermalReceipt() {
                const receiptContent = document.getElementById('receipt-content');
                const originalContents = document.body.innerHTML;

                receiptContent.style.display = 'block';
                const printContents = receiptContent.innerHTML;

                document.body.innerHTML = printContents;
                window.print();
                document.body.innerHTML = originalContents;
                receiptContent.style.display = 'none';

                location.reload();
            }

            // Initialize first row
            document.getElementById('add-product-btn').click();
        });
    </script>
</body>

</html>
