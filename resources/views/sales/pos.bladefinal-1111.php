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

        .finish-btn {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            transition: all 0.3s ease;
        }

        .finish-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.4);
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
            background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);
            transition: all 0.3s ease;
        }

        .print-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(236, 72, 153, 0.4);
        }

        .preview-btn {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            transition: all 0.3s ease;
        }

        .preview-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.4);
        }

        /* THERMAL RECEIPT STYLES - OPTIMIZED FOR 58MM (2 INCH) PRINTER */
        .thermal-receipt {
            width: 58mm !important;
            /* Changed from 80mm to 58mm */
            min-width: 58mm;
            max-width: 58mm;
            padding: 2mm 1mm !important;
            /* Reduced padding */
            font-family: 'Courier New', monospace !important;
            font-size: 9px !important;
            /* Reduced font size */
            line-height: 1.1 !important;
            /* Reduced line height */
            background: white !important;
            color: black !important;
            margin: 0 auto !important;
            overflow: hidden !important;
            word-wrap: break-word !important;
        }

        /* Ensure all elements inherit the receipt styling */
        .thermal-receipt * {
            font-family: 'Courier New', monospace !important;
            font-size: inherit !important;
            line-height: inherit !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 5px;
            border-bottom: 1px dashed #000;
            padding-bottom: 5px;
        }

        .receipt-header h1 {
            font-size: 10px !important;
            /* Reduced from 14px */
            font-weight: bold;
            margin-bottom: 3px;
            text-transform: uppercase;
            line-height: 1.1 !important;
        }

        .receipt-header p {
            font-size: 8px !important;
            /* Reduced from 10px */
            margin: 1px 0;
            line-height: 1.1 !important;
        }

        .receipt-items {
            margin: 5px 0;
        }

        .receipt-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
            font-size: 8px !important;
            /* Reduced from 11px */
            line-height: 1.1 !important;
            align-items: flex-start;
            flex-wrap: nowrap;
        }

        .receipt-item-name {
            flex: 2;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: normal;
            word-break: break-word;
            max-width: 60% !important;
            padding-right: 2px;
        }

        .receipt-item-qty {
            flex: 0.5;
            text-align: center;
            min-width: 25px;
            white-space: nowrap;
        }

        .receipt-item-price {
            flex: 0.7;
            text-align: right;
            min-width: 30px;
            white-space: nowrap;
            padding-right: 2px;
        }

        .receipt-item-total {
            flex: 0.8;
            text-align: right;
            font-weight: bold;
            min-width: 35px;
            white-space: nowrap;
        }

        .receipt-total {
            margin-top: 5px;
            border-top: 2px dashed #000;
            padding-top: 5px;
        }

        .receipt-total-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
            font-size: 9px !important;
        }

        .receipt-total-final {
            font-weight: bold;
            font-size: 10px !important;
            border-top: 1px solid #000;
            padding-top: 3px;
            margin-top: 3px;
        }

        .receipt-footer {
            text-align: center;
            margin-top: 8px;
            border-top: 1px dashed #000;
            padding-top: 5px;
            font-size: 7px !important;
            /* Reduced from 10px */
            line-height: 1 !important;
        }

        /* Column headers for items */
        .receipt-column-headers {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            border-bottom: 1px dashed #000;
            padding-bottom: 2px;
            margin-bottom: 2px;
            font-size: 8px !important;
        }

        /* Print styles for thermal receipt - OPTIMIZED */
        @media print {
            body * {
                visibility: hidden !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .thermal-receipt,
            .thermal-receipt * {
                visibility: visible !important;
            }

            .thermal-receipt {
                position: absolute !important;
                left: 0 !important;
                top: 0 !important;
                width: 58mm !important;
                min-width: 58mm !important;
                max-width: 58mm !important;
                margin: 0 !important;
                padding: 2mm 1mm !important;
                box-shadow: none !important;
                background: white !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            .no-print {
                display: none !important;
            }

            /* Remove any margins on the page */
            @page {
                margin: 0 !important;
                padding: 0 !important;
                size: 58mm auto !important;
            }
        }

        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.85);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            flex-direction: column;
        }

        .loading-content {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            text-align: center;
            max-width: 400px;
            width: 90%;
        }

        .loading-spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .loading-progress {
            width: 100%;
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            margin: 1rem 0;
            overflow: hidden;
        }

        .loading-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #10b981, #3b82f6);
            border-radius: 4px;
            width: 0%;
            transition: width 0.3s ease;
        }

        /* Print status message */
        .print-status {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            border-radius: 5px;
            z-index: 10000;
            display: none;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .print-success {
            background: #10b981;
            color: white;
            box-shadow: 0 4px 6px rgba(16, 185, 129, 0.3);
        }

        .print-error {
            background: #ef4444;
            color: white;
            box-shadow: 0 4px 6px rgba(239, 68, 68, 0.3);
        }

        /* Quick Add Styles */
        .product-quick-add {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .product-quick-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.2);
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

        .hidden {
            display: none;
        }

        /* Batch info in receipt */
        .batch-info-receipt {
            font-size: 7px !important;
            color: #666;
            margin-left: 8px;
            font-style: italic;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Optimized Loading Overlay -->
    <div class="loading-overlay" id="loading-overlay">
        <div class="loading-content">
            <div class="loading-spinner"></div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2" id="loading-title">Processing Sale</h3>
            <p class="text-gray-600 mb-4" id="loading-message">Please wait while we process your sale...</p>
            <div class="loading-progress">
                <div class="loading-progress-bar" id="loading-progress"></div>
            </div>
        </div>
    </div>

    <!-- Print Status Message -->
    <div id="print-status" class="print-status"></div>

    <!-- CSRF Token Meta Tag -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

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

            <!-- Optimized Form -->
            <form id="pos-form" action="{{ route('sales.pos.store') }}" method="POST">
                @csrf
                <input type="hidden" name="sale_type" id="sale_type" value="regular">
                <input type="hidden" name="is_thermal" id="is_thermal" value="0">
                <input type="hidden" name="bill_no" id="bill_no" value="">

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
                                    <input type="hidden" name="cgst_amount" id="cgst_amount" value="0">
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">SGST (2.5%):</span>
                                    <span class="font-semibold text-blue-600">₹<span
                                            id="sgst_amount_display">0.00</span></span>
                                    <input type="hidden" name="sgst_amount" id="sgst_amount" value="0">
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
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Customer Name:</span>
                                    <div class="relative w-48">
                                        <input type="text" name="customer_name" id="customer_name"
                                            placeholder="Walk-in Customer"
                                            class="w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Payment Method:</span>
                                    <div class="relative w-48">
                                        <select name="payment_method" id="payment_method"
                                            class="w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            <option value="cash">Cash</option>
                                            <option value="card">Card</option>
                                            <option value="upi">UPI</option>
                                            <option value="bank_transfer">Bank Transfer</option>
                                        </select>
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
                                <button type="button" id="submit-btn"
                                    class="submit-btn w-full text-white px-4 py-3 rounded-lg font-semibold flex items-center justify-center">
                                    <i class="fas fa-credit-card mr-2"></i>
                                    Complete Sale & Generate Invoice
                                </button>

                                <button type="button" id="finish-sale-btn"
                                    class="finish-btn w-full text-white px-4 py-3 rounded-lg font-semibold flex items-center justify-center">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    Finish Sale & Print Receipt
                                </button>

                                <button type="button" id="preview-receipt-btn"
                                    class="preview-btn w-full text-white px-4 py-3 rounded-lg font-semibold flex items-center justify-center">
                                    <i class="fas fa-receipt mr-2"></i>
                                    Preview Thermal Receipt
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Popular Products Section -->
        @if (isset($products) && count($products) > 0)
            <div class="card bg-white p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Popular Products</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    @foreach ($products->take(6) as $product)
                        <div class="bg-orange-50 p-4 rounded-lg border border-orange-200 cursor-pointer hover:bg-orange-100 transition-colors product-quick-add"
                            data-product-id="{{ $product->id }}" data-product-name="{{ $product->name }}"
                            data-product-price="{{ $product->selling_price }}"
                            data-product-unit="{{ $product->unit ?? 'PCS' }}">
                            <div class="text-sm text-orange-800 font-medium truncate">{{ $product->name }}</div>
                            <div class="text-orange-600 font-bold mt-1">
                                ₹{{ number_format($product->selling_price, 2) }}</div>
                            <div class="text-xs text-orange-500 mt-1">{{ $product->unit ?? 'PCS' }} | Stock:
                                {{ $product->stock }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Thermal Receipt Preview Modal -->
    <div id="receipt-preview-modal"
        class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg w-full max-w-md max-h-screen overflow-auto">
            <div class="p-4 border-b flex justify-between items-center sticky top-0 bg-white">
                <h3 class="text-lg font-semibold">Thermal Receipt Preview</h3>
                <div class="flex space-x-2">
                    <button type="button" id="print-thermal-btn"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded flex items-center">
                        <i class="fas fa-print mr-2"></i>Print & Complete Sale
                    </button>
                    <button type="button" id="close-receipt-preview"
                        class="text-gray-500 hover:text-gray-700 bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                </div>
            </div>
            <div class="p-6" id="receipt-preview-content">
                <!-- Thermal receipt preview will be loaded here -->
            </div>
        </div>
    </div>

    @php
        if (isset($products)) {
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
                            'batches' => isset($p->batches)
                                ? $p->batches
                                    ->map(function ($b) {
                                        return [
                                            'id' => $b->id,
                                            'batch_no' => $b->batch_no,
                                            'expiry_date' => $b->expiry_date ? (string) $b->expiry_date : null,
                                            'stock' => $b->stock,
                                            'selling_price' => $b->selling_price ?? null,
                                        ];
                                    })
                                    ->toArray()
                                : [],
                        ],
                    ];
                })
                ->toArray();
        } else {
            $productsForJs = [];
        }
    @endphp

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const productsData = @json($productsForJs);
            const tbody = document.getElementById('pos-rows');
            const form = document.getElementById('pos-form');
            const finishSaleBtn = document.getElementById('finish-sale-btn');
            const previewReceiptBtn = document.getElementById('preview-receipt-btn');
            const printThermalBtn = document.getElementById('print-thermal-btn');
            const closeReceiptPreview = document.getElementById('close-receipt-preview');
            const loadingOverlay = document.getElementById('loading-overlay');
            const loadingTitle = document.getElementById('loading-title');
            const loadingMessage = document.getElementById('loading-message');
            const loadingProgress = document.getElementById('loading-progress');
            const printStatus = document.getElementById('print-status');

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

            function showLoading(title, message, progress) {
                loadingTitle.textContent = title || 'Processing Sale';
                loadingMessage.textContent = message || 'Please wait...';
                loadingProgress.style.width = progress + '%';
                loadingOverlay.style.display = 'flex';
            }

            function hideLoading() {
                loadingOverlay.style.display = 'none';
                loadingProgress.style.width = '0%';
            }

            function showPrintStatus(message, isSuccess = true) {
                printStatus.textContent = message;
                printStatus.className = `print-status ${isSuccess ? 'print-success' : 'print-error'}`;
                printStatus.style.display = 'block';

                setTimeout(() => {
                    printStatus.style.display = 'none';
                }, 3000);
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
                document.getElementById('cgst_amount').value = cgst_amount.toFixed(2);
                document.getElementById('sgst_amount_display').innerText = formatIndianCurrency(sgst_amount);
                document.getElementById('sgst_amount').value = sgst_amount.toFixed(2);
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
                    if (stockInfo) {
                        stockInfo.classList.add('hidden');
                    }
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
                    if (stockInfo) {
                        stockInfo.classList.add('hidden');
                    }
                    return true;
                }

                const availableStock = batchData.stock;

                if (quantity > availableStock) {
                    if (stockInfo) {
                        stockInfo.innerHTML = `<div class="stock-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            Insufficient stock! Available: ${availableStock}
                        </div>`;
                        stockInfo.classList.remove('hidden');
                        row.classList.add('insufficient-stock');
                    }
                    return false;
                } else {
                    if (stockInfo) {
                        stockInfo.innerHTML = `<div class="stock-ok">
                            <i class="fas fa-check-circle"></i>
                            Stock available: ${availableStock}
                        </div>`;
                        stockInfo.classList.remove('hidden');
                        row.classList.remove('insufficient-stock');
                    }
                    return true;
                }
            }

            function validateRow(row) {
                let isValid = true;

                // Validate product selection
                const productSelect = row.querySelector('.product-select');
                const productValidation = productSelect.nextElementSibling;
                if (productSelect.value === '') {
                    productSelect.classList.add('error-field');
                    if (productValidation) {
                        productValidation.classList.remove('hidden');
                    }
                    isValid = false;
                } else {
                    productSelect.classList.remove('error-field');
                    if (productValidation) {
                        productValidation.classList.add('hidden');
                    }
                }

                // Validate batch selection
                const batchSelect = row.querySelector('.batch-select');
                const batchValidation = batchSelect.nextElementSibling;
                if (batchSelect.value === '') {
                    batchSelect.classList.add('error-field');
                    if (batchValidation) {
                        batchValidation.classList.remove('hidden');
                    }
                    isValid = false;
                } else {
                    batchSelect.classList.remove('error-field');
                    if (batchValidation) {
                        batchValidation.classList.add('hidden');
                    }
                }

                // Validate quantity
                const qtyInput = row.querySelector('.qty-input');
                const qtyValidation = qtyInput.nextElementSibling;
                if (qtyInput.value === '' || parseFloat(qtyInput.value) < 1) {
                    qtyInput.classList.add('error-field');
                    if (qtyValidation) {
                        qtyValidation.classList.remove('hidden');
                    }
                    isValid = false;
                } else {
                    qtyInput.classList.remove('error-field');
                    if (qtyValidation) {
                        qtyValidation.classList.add('hidden');
                    }
                }

                // Validate rate
                const rateInput = row.querySelector('.rate-input');
                const rateValidation = rateInput.parentElement.nextElementSibling;
                if (rateInput.value === '' || parseFloat(rateInput.value) <= 0) {
                    rateInput.classList.add('error-field');
                    if (rateValidation) {
                        rateValidation.classList.remove('hidden');
                    }
                    isValid = false;
                } else {
                    rateInput.classList.remove('error-field');
                    if (rateValidation) {
                        rateValidation.classList.add('hidden');
                    }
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

                validateRow(batchSelect.closest('.pos-row'));
            }

            function createNewRow() {
                const row = document.createElement('tr');
                row.className = 'pos-row';
                row.innerHTML = `
                    <td class="py-3 px-4">
                        <select name="product_id[]" class="product-select w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="">-- Select Product --</option>
                            @if (isset($products) && count($products) > 0)
                                @foreach ($products as $p)
                                    <option value="{{ $p->id }}"
                                            data-rate="{{ $p->selling_price }}"
                                            data-hsn="{{ $p->hsn_code ?? 'N/A' }}"
                                            data-gst="{{ $p->gst_rate ?? 5 }}"
                                            data-unit="{{ $p->unit ?? 'PCS' }}">
                                        {{ $p->name }} - ₹{{ number_format($p->selling_price, 2) }} ({{ $p->unit ?? 'PCS' }})
                                    </option>
                                @endforeach
                            @endif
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

                let currentBatchId = '';

                prod.addEventListener('change', function() {
                    if (currentBatchId) {
                        selectedBatches.delete(currentBatchId);
                        currentBatchId = '';
                    }

                    populateBatches(this.value, batch, rate);

                    const selectedOption = this.selectedOptions[0];
                    if (selectedOption) {
                        const unit = selectedOption.dataset.unit || 'PCS';
                        const unitDisplay = row.querySelector('.unit-display');
                        const unitInput = row.querySelector('.unit-input');
                        const unitLabel = row.querySelector('.unit-label');

                        if (unitDisplay) unitDisplay.textContent = unit;
                        if (unitInput) unitInput.value = unit;
                        if (unitLabel) unitLabel.textContent = unit;
                    }

                    updateAmounts();
                    validateRow(row);
                });

                batch.addEventListener('change', function() {
                    if (currentBatchId) {
                        selectedBatches.delete(currentBatchId);
                        currentBatchId = '';
                    }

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

            // Add new product row
            document.getElementById('add-product-btn').addEventListener('click', function() {
                const newRow = createNewRow();
                tbody.appendChild(newRow);
                bindRow(newRow);
                updateAmounts();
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

            // Form validation function
            function validateForm() {
                let allValid = true;
                let hasValidRows = false;
                let stockErrors = [];

                document.querySelectorAll('.pos-row').forEach((row, index) => {
                    const isValid = validateRow(row);
                    if (!isValid) allValid = false;

                    const productSelected = row.querySelector('.product-select').value !== '';
                    const batchSelected = row.querySelector('.batch-select').value !== '';
                    const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
                    const rate = parseFloat(row.querySelector('.rate-input').value) || 0;

                    if (productSelected && batchSelected && qty > 0 && rate > 0) {
                        hasValidRows = true;
                    }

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

                const totalAmount = parseFloat(document.getElementById('total_amount').value) || 0;

                if (!allValid) {
                    alert('Please fix all validation errors before submitting.');
                    return false;
                }

                if (!hasValidRows) {
                    alert('Please add at least one valid product to complete the sale.');
                    return false;
                }

                if (totalAmount <= 0) {
                    alert('Total amount must be greater than zero.');
                    return false;
                }

                if (stockErrors.length > 0) {
                    alert('Stock issues found:\n\n' + stockErrors.join('\n'));
                    return false;
                }

                return true;
            }

            // Submit button handler (Regular sale)
            document.getElementById('submit-btn').addEventListener('click', function() {
                if (!validateForm()) {
                    return;
                }

                // Set sale type to regular
                document.getElementById('sale_type').value = 'regular';
                document.getElementById('is_thermal').value = '0';

                // Show loading
                showLoading('Processing Sale', 'Completing transaction...', 50);

                // Submit form after short delay
                setTimeout(() => {
                    form.submit();
                }, 500);
            });

            // Finish Sale Button Handler (Thermal print)
            finishSaleBtn.addEventListener('click', function() {
                if (!validateForm()) {
                    return;
                }

                // Generate and show receipt preview
                generateThermalReceipt();
                document.getElementById('receipt-preview-modal').classList.remove('hidden');

                showPrintStatus('Receipt preview ready. Click "Print & Complete Sale" to finish.', true);
            });

            // Preview Thermal Receipt (standalone)
            previewReceiptBtn.addEventListener('click', function() {
                if (!validateForm()) {
                    return;
                }

                generateThermalReceipt();
                document.getElementById('receipt-preview-modal').classList.remove('hidden');
            });

            closeReceiptPreview.addEventListener('click', function() {
                document.getElementById('receipt-preview-modal').classList.add('hidden');
            });

            // Print Thermal Receipt Button - OPTIMIZED FOR 58MM
            printThermalBtn.addEventListener('click', function() {
                // Set thermal flag and bill number
                document.getElementById('sale_type').value = 'thermal';
                document.getElementById('is_thermal').value = '1';
                document.getElementById('bill_no').value = billCounter;

                // Close preview modal immediately
                document.getElementById('receipt-preview-modal').classList.add('hidden');

                // Show brief loading
                showLoading('Preparing Print', 'Generating receipt for 58mm printer...', 30);

                // Get the receipt HTML
                const receiptHtml = document.getElementById('receipt-preview-content').innerHTML;

                // Create a new window for printing
                const printWindow = window.open('', '_blank', 'width=600,height=800');

                // Write the receipt content to the new window
                printWindow.document.write(`
                    <!DOCTYPE html>
                    <html>
                    <head>
                        <title>Print Receipt - 58mm Thermal</title>
                        <style>
                            body {
                                font-family: 'Courier New', monospace;
                                margin: 0;
                                padding: 10px;
                                background: #f5f5f5;
                                display: flex;
                                justify-content: center;
                                align-items: flex-start;
                                min-height: 100vh;
                            }
                            .receipt-container {
                                width: 58mm;
                                background: white;
                                padding: 2mm 1mm;
                                box-shadow: 0 0 10px rgba(0,0,0,0.1);
                            }
                            @media print {
                                body {
                                    background: white;
                                    padding: 0;
                                    margin: 0;
                                    display: block;
                                }
                                .receipt-container {
                                    box-shadow: none;
                                    margin: 0;
                                    padding: 2mm 1mm;
                                    width: 58mm !important;
                                }
                                .no-print {
                                    display: none !important;
                                }
                                @page {
                                    margin: 0;
                                    padding: 0;
                                    size: 58mm auto;
                                }
                            }
                        </style>
                    </head>
                    <body>
                        <div class="receipt-container">
                            ${receiptHtml}
                        </div>
                        <div class="no-print" style="text-align: center; margin-top: 20px;">
                            <button onclick="window.print()" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; margin: 5px;">
                                Print Receipt
                            </button>
                            <button onclick="window.close()" style="padding: 10px 20px; background: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer; margin: 5px;">
                                Close
                            </button>
                            <p style="color: #666; font-size: 12px; margin-top: 10px;">
                                Paper size: 58mm (2 inch) thermal<br>
                                Make sure printer is set to correct paper size
                            </p>
                        </div>
                        <script>
                            // Auto-print when page loads
                            window.onload = function() {
                                setTimeout(function() {
                                    window.print();
                                }, 300);
                            };

                            // After printing, close window and notify parent
                            window.onafterprint = function() {
                                setTimeout(function() {
                                    window.close();
                                    if (window.opener && !window.opener.closed) {
                                        window.opener.postMessage('print_complete', '*');
                                    }
                                }, 500);
                            };

                            // Fallback: close after 10 seconds if print dialog doesn't open
                            setTimeout(function() {
                                if (!window.closed) {
                                    window.close();
                                    if (window.opener && !window.opener.closed) {
                                        window.opener.postMessage('print_complete', '*');
                                    }
                                }
                            }, 10000);
                        <\/script>
                    </body>
                    </html>
                `);
                printWindow.document.close();

                // Hide loading after a moment
                setTimeout(() => {
                    hideLoading();
                    showPrintStatus(
                        'Print window opened. Make sure to select 58mm paper size in print settings.',
                        true);
                }, 500);

                // Store the bill number in localStorage
                localStorage.setItem('billCounter', billCounter + 1);
            });

            // Listen for print completion from print window
            window.addEventListener('message', function(event) {
                if (event.data === 'print_complete') {
                    // Show loading for form submission
                    showLoading('Completing Sale', 'Updating stock and finalizing sale...', 70);

                    // Submit the form after a short delay
                    setTimeout(() => {
                        form.submit();
                    }, 1000);
                }
            });

            // Fallback: If print window closes without message
            let printWindowCheck;
            printThermalBtn.addEventListener('click', function() {
                // Start checking if print window closed
                printWindowCheck = setInterval(function() {
                    const printWindow = window.open('', '_blank');
                    if (!printWindow || printWindow.closed) {
                        clearInterval(printWindowCheck);
                        // If thermal print was initiated, submit the form
                        if (document.getElementById('is_thermal').value === '1') {
                            showLoading('Completing Sale', 'Finalizing transaction...', 80);
                            setTimeout(() => {
                                form.submit();
                            }, 1000);
                        }
                    }
                }, 1000);
            });

            function generateThermalReceipt() {
                const now = new Date();
                const dateStr = now.toLocaleDateString('en-IN');
                const timeStr = now.toLocaleTimeString('en-IN', {
                    hour: '2-digit',
                    minute: '2-digit'
                });

                // Increment bill counter
                billCounter++;
                localStorage.setItem('billCounter', billCounter);

                // Get customer name
                const customerName = document.getElementById('customer_name').value || 'Walk-in Customer';
                const paymentMethod = document.getElementById('payment_method').value;

                // Calculate totals
                const subtotal = parseFloat(document.getElementById('subtotal').value) || 0;
                const discount = parseFloat(document.getElementById('discount').value) || 0;
                const paidAmount = parseFloat(document.getElementById('paid_amount').value) || 0;
                const cgst_amount = (subtotal * 2.5) / 100;
                const sgst_amount = (subtotal * 2.5) / 100;
                const total_amount = subtotal + cgst_amount + sgst_amount;
                const balance = (total_amount - discount) - paidAmount;

                // Generate receipt HTML - OPTIMIZED FOR 58MM
                let itemsHtml = '';
                let itemCount = 0;

                document.querySelectorAll('.pos-row').forEach((row, index) => {
                    const productSelect = row.querySelector('.product-select');
                    const batchSelect = row.querySelector('.batch-select');
                    const qtyInput = row.querySelector('.qty-input');
                    const rateInput = row.querySelector('.rate-input');
                    const unitInput = row.querySelector('.unit-input');

                    if (productSelect.value && batchSelect.value) {
                        itemCount++;
                        const productName = productSelect.selectedOptions[0].text.split(' - ')[0];
                        const quantity = parseFloat(qtyInput.value);
                        const rate = parseFloat(rateInput.value);
                        const unit = unitInput.value || 'PCS';
                        const amount = quantity * rate;

                        // Get batch details
                        const selectedBatchId = batchSelect.value;
                        let batchNo = '';

                        for (const productId in productsData) {
                            const product = productsData[productId];
                            const batch = product.batches.find(b => b.id == selectedBatchId);
                            if (batch) {
                                batchNo = batch.batch_no;
                                break;
                            }
                        }

                        // Truncate product name for 58mm width
                        const maxNameLength = 20;
                        const displayName = productName.length > maxNameLength ?
                            productName.substring(0, maxNameLength - 3) + '...' :
                            productName;

                        itemsHtml += `
                            <div class="receipt-item">
                                <div class="receipt-item-name">${itemCount}. ${displayName}</div>
                                <div class="receipt-item-qty">${quantity}</div>
                                <div class="receipt-item-price">${rate.toFixed(2)}</div>
                                <div class="receipt-item-total">${amount.toFixed(2)}</div>
                            </div>
                            ${batchNo ? `<div class="batch-info-receipt">Batch: ${batchNo}</div>` : ''}
                        `;
                    }
                });

                const receiptHtml = `
                    <div class="thermal-receipt">
                        <div class="receipt-header">
                            <h1>AYUSH HEALTH CARE</h1>
                            <p>Shop No. 3, Society No. 5, Chawl No. 6</p>
                            <p>Lauji Pada, Avitsish Nagar</p>
                            <p>Kandivali (West), Mumbai - 400 067</p>
                            <p>Mobile: 98196-46965 / 9320945925</p>
                            <p>Email: ayushhealthcare2014@rediffmail.com</p>
                            <div style="text-align: center; margin: 3px 0;">-------------------------------</div>
                            <p style="font-weight: bold; font-size: 10px !important;">TAX INVOICE</p>
                            <p>GSTIN: 27AAGFA2648L1Z1</p>
                        </div>

                        <div style="margin: 5px 0;">
                            <div class="receipt-item">
                                <span style="font-weight: bold;">Bill No:</span>
                                <span>${billCounter}</span>
                            </div>
                            <div class="receipt-item">
                                <span style="font-weight: bold;">Date:</span>
                                <span>${dateStr}</span>
                            </div>
                            <div class="receipt-item">
                                <span style="font-weight: bold;">Time:</span>
                                <span>${timeStr}</span>
                            </div>
                            <div class="receipt-item">
                                <span style="font-weight: bold;">Customer:</span>
                                <span>${customerName.substring(0, 15)}${customerName.length > 15 ? '...' : ''}</span>
                            </div>
                            <div class="receipt-item">
                                <span style="font-weight: bold;">Payment:</span>
                                <span>${paymentMethod.toUpperCase()}</span>
                            </div>
                            <div style="text-align: center; margin: 3px 0;">-------------------------------</div>
                        </div>

                        <div class="receipt-items">
                            <div class="receipt-column-headers">
                                <div style="flex: 2">ITEM</div>
                                <div style="flex: 0.5">QTY</div>
                                <div style="flex: 0.7">RATE</div>
                                <div style="flex: 0.8">AMT</div>
                            </div>
                            ${itemsHtml}
                        </div>

                        <div class="receipt-total">
                            <div class="receipt-total-item">
                                <span>Subtotal:</span>
                                <span>₹${subtotal.toFixed(2)}</span>
                            </div>
                            <div class="receipt-total-item">
                                <span>CGST @2.5%:</span>
                                <span>₹${cgst_amount.toFixed(2)}</span>
                            </div>
                            <div class="receipt-total-item">
                                <span>SGST @2.5%:</span>
                                <span>₹${sgst_amount.toFixed(2)}</span>
                            </div>
                            ${discount > 0 ? `
                                                <div class="receipt-total-item">
                                                    <span>Discount:</span>
                                                    <span>-₹${discount.toFixed(2)}</span>
                                                </div>
                                            ` : ''}
                            <div class="receipt-total-final">
                                <span>TOTAL:</span>
                                <span>₹${(total_amount - discount).toFixed(2)}</span>
                            </div>
                            <div class="receipt-total-item">
                                <span>Paid:</span>
                                <span>₹${paidAmount.toFixed(2)}</span>
                            </div>
                            ${balance > 0 ? `
                                                <div class="receipt-total-item">
                                                    <span>Balance:</span>
                                                    <span>₹${balance.toFixed(2)}</span>
                                                </div>
                                            ` : ''}
                        </div>

                        <div class="receipt-footer">
                            <p>Thank you for your purchase!</p>
                            <p>Please visit again</p>
                            <div style="text-align: center; margin: 3px 0;">-------------------------------</div>
                            <p style="font-size: 7px !important;">** Computer generated receipt **</p>
                            <p style="font-size: 7px !important;">** No signature required **</p>
                        </div>
                    </div>
                `;

                document.getElementById('receipt-preview-content').innerHTML = receiptHtml;
            }

            // Discount and Paid Amount listeners
            document.getElementById('discount').addEventListener('input', updateAmounts);
            document.getElementById('paid_amount').addEventListener('input', updateAmounts);

            // Initialize with one empty row
            document.getElementById('add-product-btn').click();
        });
    </script>
</body>

</html>
