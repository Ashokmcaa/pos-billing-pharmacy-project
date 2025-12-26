<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GOVINIX POS | Smart Inventory Billing</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap"
        rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #7c3aed;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            min-height: 100vh;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.1);
        }

        .gradient-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        }

        .gradient-success {
            background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
        }

        .gradient-danger {
            background: linear-gradient(135deg, var(--danger) 0%, #dc2626 100%);
        }

        .gradient-warning {
            background: linear-gradient(135deg, var(--warning) 0%, #ea580c 100%);
        }

        .gradient-purple {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        }

        .animate-slide-in {
            animation: slideIn 0.4s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stock-high {
            background-color: #dcfce7;
            color: #166534;
        }

        .stock-medium {
            background-color: #fef3c7;
            color: #92400e;
        }

        .stock-low {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .stock-out {
            background-color: #f3f4f6;
            color: #6b7280;
        }

        .stock-indicator {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.625rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        /* Thermal Receipt */
        .thermal-receipt {
            width: 58mm !important;
            min-width: 58mm;
            max-width: 58mm;
            padding: 1mm !important;
            font-family: 'JetBrains Mono', monospace !important;
            font-size: 7px !important;
            line-height: 1 !important;
            background: white !important;
            color: black !important;
            margin: 0 auto !important;
            overflow: hidden !important;
        }

        @media print {
            body * {
                visibility: hidden !important;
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
                margin: 0 !important;
                padding: 1mm !important;
                box-shadow: none !important;
                page-break-inside: avoid !important;
            }

            @page {
                margin: 0 !important;
                padding: 0 !important;
                size: 58mm auto !important;
            }
        }

        /* Custom Scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 3px;
        }

        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 1rem;
        }

        /* Cart Table */
        .cart-table-container {
            max-height: 400px;
            overflow-y: auto;
        }

        /* Fix for table alignment */
        .pos-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .pos-table th,
        .pos-table td {
            padding: 12px 16px;
            text-align: left;
            vertical-align: middle;
            white-space: nowrap;
        }

        .pos-table th {
            background: linear-gradient(to right, #1e40af, #1e3a8a);
            color: white;
            font-weight: 600;
            position: sticky;
            top: 0;
        }

        .pos-table tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Input Styling */
        .input-modern {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.75rem;
            background: white;
            color: #1f2937;
            transition: all 0.2s;
            outline: none;
        }

        .input-modern:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
        }

        /* Select Styling */
        .select-modern {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.75rem;
            background: white url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%232563eb'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E") no-repeat right 1rem center;
            background-size: 1.5em;
            appearance: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .select-modern:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
        }

        /* Button Styling */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
        }

        .btn-purple {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            color: white;
        }

        .btn-purple:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.3);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger) 0%, #dc2626 100%);
            color: white;
        }

        /* Thermal Print Button Animation */
        .thermal-pulse {
            animation: thermalPulse 2s infinite;
        }

        @keyframes thermalPulse {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(139, 92, 246, 0.7);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(139, 92, 246, 0);
            }
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Loading Overlay -->
    <div id="loading-overlay" class="fixed inset-0 bg-black/90 hidden justify-center items-center z-50">
        <div class="glass-effect p-8 rounded-2xl text-center animate-slide-in">
            <div class="flex justify-center space-x-2 mb-4">
                <div class="w-3 h-3 bg-blue-500 rounded-full animate-pulse"></div>
                <div class="w-3 h-3 bg-blue-500 rounded-full animate-pulse" style="animation-delay: 0.2s"></div>
                <div class="w-3 h-3 bg-blue-500 rounded-full animate-pulse" style="animation-delay: 0.4s"></div>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-2" id="loading-title">Processing</h3>
            <p class="text-gray-600" id="loading-message">Updating inventory...</p>
        </div>
    </div>

    <!-- Notification -->
    <div id="notification"
        class="fixed top-6 right-6 glass-effect p-4 rounded-xl shadow-2xl hidden z-40 animate-slide-in">
        <div class="flex items-center">
            <div class="w-10 h-10 rounded-full gradient-success flex items-center justify-center mr-3">
                <i class="fas fa-check text-white"></i>
            </div>
            <div>
                <h4 class="font-semibold text-gray-800" id="notification-title">Success</h4>
                <p class="text-sm text-gray-600" id="notification-message"></p>
            </div>
        </div>
    </div>

    <!-- Stock Alert Modal -->
    <div id="stock-alert-modal" class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-40">
        <div class="glass-effect w-full max-w-md rounded-2xl overflow-hidden">
            <div class="p-6 gradient-danger text-white">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle text-2xl mr-3"></i>
                    <h3 class="text-xl font-semibold">Stock Alert</h3>
                </div>
            </div>
            <div class="p-6">
                <p id="stock-alert-message" class="text-gray-700 mb-4"></p>
                <div class="flex justify-end space-x-3">
                    <button id="cancel-sale"
                        class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        Cancel
                    </button>
                    <button id="force-continue" class="px-4 py-2 gradient-danger text-white rounded-lg">
                        Continue Anyway
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Print Options Modal -->
    <div id="print-options-modal" class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-40">
        <div class="glass-effect w-full max-w-md rounded-2xl overflow-hidden">
            <div class="p-6 gradient-purple text-white">
                <div class="flex items-center">
                    <i class="fas fa-print text-2xl mr-3"></i>
                    <h3 class="text-xl font-semibold">Print Options</h3>
                </div>
            </div>
            <div class="p-6">
                <p class="text-gray-700 mb-4">Select printing method:</p>
                <div class="space-y-3">
                    <button id="print-thermal-btn" class="w-full btn btn-purple">
                        <i class="fas fa-receipt mr-2"></i>
                        Print Thermal (58mm)
                    </button>
                    <button id="print-a4-btn"
                        class="w-full bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200">
                        <i class="fas fa-file-pdf mr-2"></i>
                        Print A4 Invoice
                    </button>
                    <button id="print-both-btn"
                        class="w-full bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200">
                        <i class="fas fa-print mr-2"></i>
                        Print Both
                    </button>
                </div>
                <div class="flex justify-end mt-6">
                    <button id="close-print-options"
                        class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-6 max-w-7xl">
        <!-- Header -->
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-8 gap-6">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 rounded-2xl gradient-primary flex items-center justify-center shadow-xl">
                    <i class="fas fa-cash-register text-white text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl lg:text-4xl font-bold text-gray-800">GOVINIX POS PRO</h1>
                    <p class="text-gray-600 mt-1 flex items-center">
                        <i class="fas fa-shield-alt text-green-500 mr-2"></i>
                        Advanced Inventory Management & Billing System
                    </p>
                </div>
            </div>

            <!-- Live Stats -->
            <div class="flex flex-wrap gap-4">
                <div class="glass-effect px-5 py-4 min-w-[170px]">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-xl gradient-success flex items-center justify-center mr-3">
                            <i class="fas fa-rupee-sign text-white"></i>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Today's Sales</div>
                            <div class="text-xl font-bold text-gray-800">₹<span id="today-sales">0.00</span></div>
                        </div>
                    </div>
                </div>
                <div class="glass-effect px-5 py-4 min-w-[170px]">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-xl gradient-primary flex items-center justify-center mr-3">
                            <i class="fas fa-boxes text-white"></i>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Total Stock</div>
                            <div class="text-xl font-bold text-gray-800"><span
                                    id="total-stock">{{ $products->sum('stock') }}</span> items</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Products Section -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Product Search & Categories -->
                <div class="glass-effect p-6">
                    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-6 gap-4">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Products Inventory</h2>
                            <p class="text-gray-500 text-sm mt-1">Real-time stock availability</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="relative">
                                <input type="text" placeholder="Search products..."
                                    class="input-modern w-64 pl-10" id="product-search">
                                <i
                                    class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            </div>
                            <button
                                class="px-4 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200">
                                <i class="fas fa-filter mr-2"></i>Filter
                            </button>
                        </div>
                    </div>

                    <!-- Product Grid -->
                    <div class="product-grid" id="product-grid">
                        @foreach ($products as $product)
                            @php
                                $stockLevel = 'high';
                                if ($product->stock <= 0) {
                                    $stockLevel = 'out';
                                } elseif ($product->stock <= 5) {
                                    $stockLevel = 'low';
                                } elseif ($product->stock <= 15) {
                                    $stockLevel = 'medium';
                                }

                                $stockBadgeClass = [
                                    'high' => 'stock-high',
                                    'medium' => 'stock-medium',
                                    'low' => 'stock-low',
                                    'out' => 'stock-out',
                                ][$stockLevel];
                            @endphp

                            <div class="product-card bg-white border border-gray-200 rounded-2xl p-4 hover:shadow-lg transition-all duration-200 cursor-pointer group"
                                data-product-id="{{ $product->id }}" data-product-name="{{ $product->name }}"
                                data-product-price="{{ $product->selling_price }}"
                                data-product-unit="{{ $product->unit ?? 'PCS' }}"
                                data-product-stock="{{ $product->stock }}"
                                data-product-hsn="{{ $product->hsn_code ?? 'N/A' }}"
                                data-product-gst="{{ $product->gst_rate ?? 5 }}"
                                data-stock-level="{{ $stockLevel }}">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex-1">
                                        <h3
                                            class="font-semibold text-gray-800 text-sm truncate group-hover:text-blue-600">
                                            {{ $product->name }}
                                        </h3>
                                        <div class="flex items-center space-x-2 mt-1">
                                            <span class="text-xs text-gray-500">{{ $product->unit ?? 'PCS' }}</span>
                                            <span class="stock-indicator {{ $stockBadgeClass }}">
                                                <i
                                                    class="fas fa-{{ $stockLevel == 'out' ? 'times' : 'box' }} mr-1 text-xs"></i>
                                                {{ $product->stock }} in stock
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-end justify-between">
                                    <div>
                                        <div class="text-lg font-bold text-gray-800">
                                            ₹{{ number_format($product->selling_price, 2) }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            <span class="font-medium">GST: {{ $product->gst_rate ?? 5 }}%</span>
                                            <span class="mx-1">•</span>
                                            <span>HSN: {{ $product->hsn_code ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                    <button
                                        class="add-product-btn w-9 h-9 gradient-success text-white rounded-xl flex items-center justify-center hover:shadow-md transition-all duration-200 {{ $product->stock <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                        {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Cart Section -->
                <div class="glass-effect p-6">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Shopping Cart</h2>
                            <p class="text-gray-500 text-sm mt-1">Items selected for billing</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="text-right">
                                <div class="text-sm text-gray-500">Total Items</div>
                                <div id="item-count" class="text-2xl font-bold text-blue-600">0</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm text-gray-500">Cart Value</div>
                                <div id="cart-value" class="text-2xl font-bold text-green-600">₹0.00</div>
                            </div>
                        </div>
                    </div>

                    <!-- Cart Table -->
                    <div class="cart-table-container">
                        <table class="w-full pos-table">
                            <thead>
                                <tr>
                                    <th class="rounded-tl-xl">Product Details</th>
                                    <th>Batch</th>
                                    <th>Quantity</th>
                                    <th>Rate (₹)</th>
                                    <th>Amount (₹)</th>
                                    <th class="rounded-tr-xl">Action</th>
                                </tr>
                            </thead>
                            <tbody id="pos-rows" class="custom-scrollbar">
                                <!-- Rows will be dynamically added -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Add Row Button -->
                    <div class="mt-6 flex justify-center">
                        <button id="add-product-btn" class="btn btn-primary">
                            <i class="fas fa-plus-circle mr-2"></i>
                            Add New Item
                        </button>
                    </div>
                </div>
            </div>

            <!-- Payment Section -->
            <div class="lg:col-span-1">
                <div class="glass-effect p-6 h-full flex flex-col">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Payment & Billing</h2>

                    <!-- Customer Info -->
                    <div class="mb-6">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 rounded-xl gradient-primary flex items-center justify-center mr-3">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Customer Details</h3>
                                <p class="text-sm text-gray-500">Enter customer information</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-user-circle mr-1"></i> Customer Name
                                </label>
                                <input type="text" id="customer_name" placeholder="Walk-in Customer"
                                    class="input-modern">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-credit-card mr-1"></i> Payment Method
                                </label>
                                <select id="payment_method" class="select-modern w-full">
                                    <option value="cash">💵 Cash Payment</option>
                                    <option value="card">💳 Credit/Debit Card</option>
                                    <option value="upi">📱 UPI Payment</option>
                                    <option value="bank_transfer">🏦 Bank Transfer</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Amount Breakdown -->
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-800 mb-4">Bill Breakdown</h3>
                        <div class="space-y-3 bg-gray-50 p-4 rounded-xl">
                            <div class="flex justify-between items-center py-2">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-semibold text-gray-800">₹<span
                                        id="subtotal_display">0.00</span></span>
                            </div>
                            <div class="flex justify-between items-center py-2">
                                <span class="text-gray-600">CGST (2.5%)</span>
                                <span class="text-blue-600 font-semibold">₹<span
                                        id="cgst_amount_display">0.00</span></span>
                            </div>
                            <div class="flex justify-between items-center py-2">
                                <span class="text-gray-600">SGST (2.5%)</span>
                                <span class="text-blue-600 font-semibold">₹<span
                                        id="sgst_amount_display">0.00</span></span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-t border-gray-200 pt-3">
                                <span class="text-gray-600">Discount</span>
                                <div class="relative w-32">
                                    <span
                                        class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">₹</span>
                                    <input type="number" id="discount" value="0" min="0"
                                        step="0.01" class="input-modern p-2 pl-7 text-right">
                                </div>
                            </div>
                            <div class="flex justify-between items-center py-2">
                                <span class="text-gray-600">Paid Amount</span>
                                <div class="relative w-32">
                                    <span
                                        class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">₹</span>
                                    <input type="number" id="paid_amount" value="0" min="0"
                                        step="0.01" class="input-modern p-2 pl-7 text-right">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Amount Card -->
                    <div class="mb-6 p-5 gradient-primary rounded-2xl shadow-xl">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-white/90">Total Amount</span>
                            <span class="text-3xl font-bold text-white">₹<span
                                    id="total_amount_display">0.00</span></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-white/70 text-sm">Balance Due</span>
                            <span class="text-xl font-semibold text-green-300">₹<span
                                    id="balance_display">0.00</span></span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="space-y-3 mt-auto">
                        <button id="submit-btn" class="w-full btn btn-success">
                            <i class="fas fa-check-circle mr-2"></i>
                            Complete Sale
                        </button>

                        <button id="print-receipt-btn" class="w-full btn btn-primary">
                            <i class="fas fa-print mr-2"></i>
                            Print Receipt
                        </button>

                        <button id="thermal-print-btn" class="w-full btn btn-purple thermal-pulse">
                            <i class="fas fa-receipt mr-2"></i>
                            Thermal Print (58mm)
                        </button>

                        <button id="preview-receipt-btn"
                            class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 px-6 py-3 rounded-xl font-semibold transition-all duration-200">
                            <i class="fas fa-eye mr-2"></i>
                            Preview Receipt
                        </button>

                        <button id="clear-cart"
                            class="w-full bg-red-50 hover:bg-red-100 text-red-600 px-6 py-3 rounded-xl font-semibold transition-all duration-200">
                            <i class="fas fa-trash-alt mr-2"></i>
                            Clear Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Receipt Preview Modal -->
    <div id="receipt-preview-modal" class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-40">
        <div class="glass-effect w-full max-w-md max-h-[90vh] overflow-hidden">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Receipt Preview</h3>
                <div class="flex space-x-3">
                    <button id="direct-print-thermal-btn" class="btn btn-purple text-sm px-4 py-2">
                        <i class="fas fa-receipt mr-2"></i>Thermal Print
                    </button>
                    <button id="close-receipt-preview"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-xl font-medium text-sm">
                        <i class="fas fa-times mr-2"></i>Close
                    </button>
                </div>
            </div>
            <div class="p-6 overflow-auto max-h-[70vh]" id="receipt-preview-content">
                <!-- Receipt will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Products Data for JavaScript -->
    @php
        $productsData = [];
        foreach ($products as $product) {
            $productsData[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'selling_price' => $product->selling_price,
                'stock' => $product->stock,
                'unit' => $product->unit ?? 'PCS',
                'hsn_code' => $product->hsn_code ?? 'N/A',
                'gst_rate' => $product->gst_rate ?? 5,
                'batches' => $product->batches
                    ->map(function ($batch) {
                        return [
                            'id' => $batch->id,
                            'batch_no' => $batch->batch_no,
                            'expiry_date' => $batch->expiry_date ? $batch->expiry_date->format('Y-m-d') : null,
                            'stock' => $batch->stock,
                            'selling_price' => $batch->selling_price ?? null,
                        ];
                    })
                    ->toArray(),
            ];
        }
    @endphp

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // CSRF Token for AJAX requests
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Products data
            const productsData = @json($productsData);

            // Cart data
            let cartItems = [];
            let rowCounter = 0;
            let currentSaleId = null;

            // DOM Elements
            const tbody = document.getElementById('pos-rows');
            const loadingOverlay = document.getElementById('loading-overlay');
            const notification = document.getElementById('notification');
            const stockAlertModal = document.getElementById('stock-alert-modal');
            const printOptionsModal = document.getElementById('print-options-modal');
            const receiptPreviewModal = document.getElementById('receipt-preview-modal');

            // Show notification
            function showNotification(title, message, type = 'success') {
                const titleEl = document.getElementById('notification-title');
                const messageEl = document.getElementById('notification-message');
                const iconDiv = notification.querySelector('div:first-child');

                titleEl.textContent = title;
                messageEl.textContent = message;

                // Update icon
                const iconClasses = {
                    'success': 'gradient-success',
                    'error': 'gradient-danger',
                    'warning': 'gradient-warning'
                };

                iconDiv.className =
                    `w-10 h-10 rounded-full ${iconClasses[type] || 'gradient-success'} flex items-center justify-center mr-3`;
                iconDiv.innerHTML =
                    `<i class="fas fa-${type === 'success' ? 'check' : type === 'error' ? 'times' : 'exclamation-triangle'} text-white"></i>`;

                notification.classList.remove('hidden');
                setTimeout(() => notification.classList.add('hidden'), 3000);
            }

            // Format currency
            function formatCurrency(amount) {
                return parseFloat(amount).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }

            // Get stock level class
            function getStockLevelClass(stock) {
                if (stock <= 0) return 'stock-out';
                if (stock <= 5) return 'stock-low';
                if (stock <= 15) return 'stock-medium';
                return 'stock-high';
            }

            // Update cart totals
            function updateCart() {
                let subtotal = 0;
                let itemCount = 0;

                cartItems = [];

                document.querySelectorAll('.pos-row').forEach(row => {
                    const productId = row.querySelector('.product-select').value;
                    const batchId = row.querySelector('.batch-select').value;
                    const quantity = parseFloat(row.querySelector('.qty-input').value) || 0;
                    const rate = parseFloat(row.querySelector('.rate-input').value) || 0;
                    const amount = quantity * rate;

                    if (productId && quantity > 0) {
                        subtotal += amount;
                        itemCount++;

                        cartItems.push({
                            product_id: productId,
                            batch_id: batchId || null,
                            quantity: quantity,
                            rate: rate,
                            amount: amount
                        });

                        // Update amount display
                        const amountDisplay = row.querySelector('.amount-display');
                        if (amountDisplay) {
                            amountDisplay.textContent = '₹' + formatCurrency(amount);
                        }
                    }
                });

                // Calculate taxes
                const cgstRate = 2.5;
                const sgstRate = 2.5;
                const cgstAmount = (subtotal * cgstRate) / 100;
                const sgstAmount = (subtotal * sgstRate) / 100;
                const taxAmount = cgstAmount + sgstAmount;
                const discount = parseFloat(document.getElementById('discount').value) || 0;
                const totalAmount = subtotal + taxAmount - discount;
                const paidAmount = parseFloat(document.getElementById('paid_amount').value) || totalAmount;
                const balance = totalAmount - paidAmount;

                // Update displays
                document.getElementById('subtotal_display').textContent = formatCurrency(subtotal);
                document.getElementById('cgst_amount_display').textContent = formatCurrency(cgstAmount);
                document.getElementById('sgst_amount_display').textContent = formatCurrency(sgstAmount);
                document.getElementById('total_amount_display').textContent = formatCurrency(totalAmount);
                document.getElementById('balance_display').textContent = formatCurrency(balance);
                document.getElementById('item-count').textContent = itemCount;
                document.getElementById('cart-value').textContent = '₹' + formatCurrency(totalAmount);

                // Auto-update paid amount
                if (document.getElementById('paid_amount').value === '0' && totalAmount > 0) {
                    document.getElementById('paid_amount').value = totalAmount.toFixed(2);
                }

                return {
                    subtotal,
                    itemCount,
                    totalAmount,
                    discount,
                    paidAmount,
                    balance
                };
            }

            // Check stock availability
            function checkStockAvailability() {
                const issues = [];

                cartItems.forEach(item => {
                    const product = productsData[item.product_id];
                    if (product) {
                        let availableStock = product.stock;

                        // Check batch stock if batch is selected
                        if (item.batch_id) {
                            const batch = product.batches.find(b => b.id == item.batch_id);
                            if (batch) {
                                availableStock = batch.stock;
                            }
                        }

                        if (item.quantity > availableStock) {
                            issues.push({
                                product: product.name,
                                available: availableStock,
                                requested: item.quantity,
                                batch: item.batch_id ? product.batches.find(b => b.id == item
                                    .batch_id)?.batch_no : null
                            });
                        }
                    }
                });

                return issues;
            }

            // Update product stocks after sale
            function updateProductStocks() {
                // Deduct stock from productsData
                cartItems.forEach(item => {
                    const product = productsData[item.product_id];
                    if (product) {
                        // Update product stock
                        product.stock -= item.quantity;

                        // Update batch stock if applicable
                        if (item.batch_id) {
                            const batch = product.batches.find(b => b.id == item.batch_id);
                            if (batch) {
                                batch.stock -= item.quantity;
                            }
                        }

                        // Update product card UI
                        updateProductCardUI(item.product_id);
                    }
                });

                // Update total stock display
                updateTotalStockDisplay();
            }

            // Update product card UI
            function updateProductCardUI(productId) {
                const productCard = document.querySelector(`.product-card[data-product-id="${productId}"]`);
                if (productCard) {
                    const product = productsData[productId];
                    const stockIndicator = productCard.querySelector('.stock-indicator');
                    const addButton = productCard.querySelector('.add-product-btn');
                    const stockLevel = getStockLevelClass(product.stock);

                    // Update stock indicator
                    stockIndicator.className = `stock-indicator ${stockLevel}`;
                    stockIndicator.innerHTML =
                        `<i class="fas fa-${product.stock <= 0 ? 'times' : 'box'} mr-1 text-xs"></i>${product.stock} in stock`;

                    // Update button
                    if (product.stock <= 0) {
                        addButton.classList.add('opacity-50', 'cursor-not-allowed');
                        addButton.disabled = true;
                    } else {
                        addButton.classList.remove('opacity-50', 'cursor-not-allowed');
                        addButton.disabled = false;
                    }

                    // Update data attributes
                    productCard.dataset.productStock = product.stock;
                    productCard.dataset.stockLevel = stockLevel;
                }
            }

            // Update total stock display
            function updateTotalStockDisplay() {
                const totalStock = Object.values(productsData).reduce((sum, product) => sum + product.stock, 0);
                document.getElementById('total-stock').textContent = totalStock;
            }

            // Generate thermal receipt HTML
            function generateThermalReceiptHtml(saleData) {
                const now = new Date();
                const dateStr = now.toLocaleDateString('en-IN');
                const timeStr = now.toLocaleTimeString('en-IN', {
                    hour: '2-digit',
                    minute: '2-digit'
                });

                const customerName = saleData.customer_name || 'Walk-in Customer';
                const paymentMethod = saleData.payment_method || 'cash';
                const subtotal = saleData.subtotal || 0;
                const cgst = saleData.cgstAmount || 0;
                const sgst = saleData.sgstAmount || 0;
                const discount = saleData.discount || 0;
                const total = saleData.totalAmount || 0;
                const paid = saleData.paidAmount || total;
                const balance = saleData.balance || 0;

                // Build items HTML
                let itemsHtml = '';
                let itemCount = 0;

                cartItems.forEach(item => {
                    itemCount++;
                    const product = productsData[item.product_id];
                    const productName = product ? product.name : 'Unknown Product';

                    // Truncate long names for thermal printer
                    const displayName = productName.length > 20 ?
                        productName.substring(0, 17) + '...' : productName;

                    itemsHtml += `
                        <div style="display:flex;justify-content:space-between;padding:1px 0;font-size:7px;">
                            <div style="flex:3;text-align:left;">${itemCount}. ${displayName}</div>
                            <div style="flex:1;text-align:center;">${item.quantity}</div>
                            <div style="flex:1;text-align:center;">${item.rate.toFixed(2)}</div>
                            <div style="flex:1;text-align:right;">${item.amount.toFixed(2)}</div>
                        </div>
                    `;
                });

                return `
                    <div class="thermal-receipt">
                        <div style="text-align:center;font-weight:bold;margin-bottom:2px;">
                            AYUSH HEALTH CARE
                        </div>
                        <div style="text-align:center;font-size:6px;margin-bottom:2px;">
                            Shop No. 3, Society No. 5, Chawl No. 6
                        </div>
                        <div style="text-align:center;font-size:6px;margin-bottom:2px;">
                            Lauji Pada, Avitsish Nagar
                        </div>
                        <div style="text-align:center;font-size:6px;margin-bottom:2px;">
                            Kandivali (West), Mumbai - 400 067
                        </div>
                        <div style="text-align:center;font-size:6px;margin-bottom:2px;">
                            Mobile: 98196-46965
                        </div>
                        <div style="text-align:center;margin:2px 0;font-size:6px;">
                            -----------------------------------
                        </div>
                        <div style="text-align:center;font-weight:bold;font-size:7px;margin-bottom:2px;">
                            TAX INVOICE
                        </div>
                        <div style="text-align:center;font-size:6px;margin-bottom:2px;">
                            GSTIN: 27AAGFA2648L1Z1
                        </div>

                        <div style="display:flex;justify-content:space-between;font-size:6px;margin-bottom:2px;">
                            <div>Bill: ${currentSaleId || 'POS-' + Date.now()}</div>
                            <div>${dateStr} ${timeStr}</div>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:6px;margin-bottom:2px;">
                            <div>Cust: ${customerName.substring(0,12)}${customerName.length>12?'...':''}</div>
                            <div>${paymentMethod.toUpperCase()}</div>
                        </div>
                        <div style="text-align:center;margin:2px 0;font-size:6px;">
                            -----------------------------------
                        </div>

                        <div style="font-size:6px;margin-bottom:2px;">
                            <div style="display:flex;justify-content:space-between;font-weight:bold;border-bottom:1px dashed #000;padding-bottom:1px;">
                                <div style="flex:3;text-align:left;">ITEM</div>
                                <div style="flex:1;text-align:center;">QTY</div>
                                <div style="flex:1;text-align:center;">RATE</div>
                                <div style="flex:1;text-align:right;">AMT</div>
                            </div>
                            ${itemsHtml}
                        </div>

                        <div style="text-align:center;margin:2px 0;font-size:6px;">
                            -----------------------------------
                        </div>

                        <div style="font-size:6px;">
                            <div style="display:flex;justify-content:space-between;padding:1px 0;">
                                <div>Subtotal:</div>
                                <div>₹${subtotal.toFixed(2)}</div>
                            </div>
                            <div style="display:flex;justify-content:space-between;padding:1px 0;">
                                <div>CGST 2.5%:</div>
                                <div>₹${cgst.toFixed(2)}</div>
                            </div>
                            <div style="display:flex;justify-content:space-between;padding:1px 0;">
                                <div>SGST 2.5%:</div>
                                <div>₹${sgst.toFixed(2)}</div>
                            </div>
                            ${discount > 0 ? `
                                            <div style="display:flex;justify-content:space-between;padding:1px 0;">
                                                <div>Discount:</div>
                                                <div>-₹${discount.toFixed(2)}</div>
                                            </div>
                                        ` : ''}
                            <div style="display:flex;justify-content:space-between;padding:2px 0;font-weight:bold;border-top:1px dashed #000;">
                                <div>TOTAL:</div>
                                <div>₹${total.toFixed(2)}</div>
                            </div>
                            <div style="display:flex;justify-content:space-between;padding:1px 0;">
                                <div>Paid:</div>
                                <div>₹${paid.toFixed(2)}</div>
                            </div>
                            ${balance > 0 ? `
                                            <div style="display:flex;justify-content:space-between;padding:1px 0;">
                                                <div>Balance:</div>
                                                <div>₹${balance.toFixed(2)}</div>
                                            </div>
                                        ` : ''}
                        </div>

                        <div style="text-align:center;margin:2px 0;font-size:6px;">
                            -----------------------------------
                        </div>
                        <div style="text-align:center;font-size:6px;margin-bottom:1px;">
                            Thank you for your purchase!
                        </div>
                        <div style="text-align:center;font-size:6px;margin-bottom:1px;">
                            Please visit again
                        </div>
                        <div style="text-align:center;font-size:6px;margin-bottom:1px;">
                            ** Computer generated **
                        </div>
                        <div style="text-align:center;font-size:6px;">
                            ** No signature required **
                        </div>
                    </div>
                `;
            }

            // Print thermal receipt
            function printThermalReceipt(saleData) {
                const receiptHtml = generateThermalReceiptHtml(saleData);

                // Create print window
                const printWindow = window.open('', '_blank', 'width=400,height=600');
                printWindow.document.write(`
                    <!DOCTYPE html>
                    <html>
                    <head>
                        <title>Thermal Print - ${currentSaleId || 'POS Receipt'}</title>
                        <style>
                            body {
                                margin: 0;
                                padding: 0;
                                background: #f5f5f5;
                                display: flex;
                                justify-content: center;
                                align-items: center;
                                min-height: 100vh;
                            }
                            .print-controls {
                                position: fixed;
                                bottom: 20px;
                                left: 50%;
                                transform: translateX(-50%);
                                background: white;
                                padding: 15px;
                                border-radius: 10px;
                                box-shadow: 0 4px 20px rgba(0,0,0,0.15);
                                text-align: center;
                                z-index: 1000;
                            }
                            @media print {
                                body {
                                    background: white;
                                    padding: 0;
                                }
                                .print-controls {
                                    display: none !important;
                                }
                            }
                        </style>
                    </head>
                    <body>
                        ${receiptHtml}
                        <div class="print-controls">
                            <div class="mb-3">
                                <div class="text-sm text-gray-600">Ready to print thermal receipt</div>
                                <div class="text-xs text-gray-500">Paper Size: 58mm (2 inch)</div>
                            </div>
                            <button onclick="window.print()" style="padding:10px 20px;background:#8b5cf6;color:white;border:none;border-radius:8px;cursor:pointer;font-weight:600;margin:5px;">
                                <i class="fas fa-print mr-2"></i> Print Now
                            </button>
                            <button onclick="window.close()" style="padding:10px 20px;background:#6c757d;color:white;border:none;border-radius:8px;cursor:pointer;font-weight:600;margin:5px;">
                                <i class="fas fa-times mr-2"></i> Close
                            </button>
                        </div>
                        <script>
                            // Auto print after 500ms
                            setTimeout(function() {
                                window.print();
                            }, 500);

                            // After printing, update stock and close window
                            window.onafterprint = function() {
                                setTimeout(function() {
                                    if (window.opener && !window.opener.closed) {
                                        window.opener.postMessage({
                                            type: 'thermal_print_complete',
                                            saleId: '${currentSaleId}'
                                        }, '*');
                                    }
                                    window.close();
                                }, 1000);
                            };
                        <\/script>
                    </body>
                    </html>
                `);
                printWindow.document.close();
            }

            // Process sale (common function for both regular and thermal sales)
            async function processSale(isThermal = false) {
                const {
                    itemCount,
                    totalAmount
                } = updateCart();

                if (itemCount === 0) {
                    showNotification('Empty Cart', 'Please add products to cart', 'error');
                    return false;
                }

                // Check stock availability
                const stockIssues = checkStockAvailability();
                if (stockIssues.length > 0) {
                    let message = 'Stock issues found:\n\n';
                    stockIssues.forEach(issue => {
                        message += `• ${issue.product}`;
                        if (issue.batch) message += ` (Batch: ${issue.batch})`;
                        message += `: Available ${issue.available}, Requested ${issue.requested}\n`;
                    });

                    document.getElementById('stock-alert-message').textContent = message;
                    stockAlertModal.classList.remove('hidden');
                    return false;
                }

                // Prepare sale data
                const saleData = {
                    customer_name: document.getElementById('customer_name').value || 'Walk-in Customer',
                    payment_method: document.getElementById('payment_method').value,
                    discount: parseFloat(document.getElementById('discount').value) || 0,
                    paid_amount: parseFloat(document.getElementById('paid_amount').value) || totalAmount,
                    product_id: cartItems.map(item => item.product_id),
                    batch_id: cartItems.map(item => item.batch_id),
                    quantity: cartItems.map(item => item.quantity),
                    rate: cartItems.map(item => item.rate),
                    subtotal: cartItems.reduce((sum, item) => sum + item.amount, 0),
                    total_amount: totalAmount,
                    is_thermal: isThermal ? 1 : 0,
                    _token: csrfToken
                };

                // Show loading
                loadingOverlay.classList.remove('hidden');
                document.getElementById('loading-message').textContent = 'Processing sale...';

                try {
                    // Submit sale via AJAX
                    const response = await fetch('{{ route('sales.pos.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify(saleData)
                    });

                    const result = await response.json();

                    if (result.success) {
                        currentSaleId = result.sale_id;

                        // Update local stock data immediately
                        updateProductStocks();

                        // Update today's sales
                        const todaySales = document.getElementById('today-sales');
                        const currentSales = parseFloat(todaySales.textContent.replace(/,/g, '')) || 0;
                        todaySales.textContent = formatCurrency(currentSales + totalAmount);

                        showNotification('Success', result.message);

                        // If thermal print requested, print receipt
                        if (isThermal) {
                            printThermalReceipt({
                                ...saleData,
                                cgstAmount: (saleData.subtotal * 2.5) / 100,
                                sgstAmount: (saleData.subtotal * 2.5) / 100,
                                balance: saleData.total_amount - saleData.paid_amount
                            });
                        }

                        // Clear cart and reset form
                        setTimeout(() => {
                            clearCartAndResetForm();
                        }, isThermal ? 2000 : 1000); // Wait longer if printing

                        return true;
                    } else {
                        showNotification('Error', result.message, 'error');
                        return false;
                    }
                } catch (error) {
                    showNotification('Error', 'Failed to process sale: ' + error.message, 'error');
                    return false;
                } finally {
                    loadingOverlay.classList.add('hidden');
                }
            }

            // Clear cart and reset form
            function clearCartAndResetForm() {
                // Clear cart rows
                while (tbody.firstChild) {
                    tbody.removeChild(tbody.firstChild);
                }
                tbody.appendChild(createProductRow());

                // Reset form
                document.getElementById('customer_name').value = '';
                document.getElementById('payment_method').value = 'cash';
                document.getElementById('discount').value = '0';
                document.getElementById('paid_amount').value = '0';

                // Update cart display
                updateCart();
            }

            // Create product row
            function createProductRow(productData = null) {
                rowCounter++;
                const rowId = 'row-' + rowCounter;
                const row = document.createElement('tr');
                row.id = rowId;
                row.className = 'pos-row';

                // Product options
                let productOptions = '<option value="">-- Select Product --</option>';
                Object.values(productsData).forEach(product => {
                    const stockClass = getStockLevelClass(product.stock);
                    productOptions += `
                        <option value="${product.id}"
                                data-price="${product.selling_price}"
                                data-stock="${product.stock}"
                                ${product.stock <= 0 ? 'disabled' : ''}>
                            ${product.name} (${product.unit}) - ₹${formatCurrency(product.selling_price)}
                            ${product.stock <= 0 ? ' - OUT OF STOCK' : ''}
                        </option>
                    `;
                });

                row.innerHTML = `
                    <td>
                        <select class="product-select select-modern w-full" required>
                            ${productOptions}
                        </select>
                        <div class="product-details mt-2 text-xs text-gray-500 hidden">
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <span class="text-gray-400">Stock:</span>
                                    <span class="stock-info font-medium ml-1">0</span>
                                </div>
                                <div>
                                    <span class="text-gray-400">GST:</span>
                                    <span class="gst-info font-medium ml-1">0%</span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <select class="batch-select select-modern w-full">
                            <option value="">-- Select Batch --</option>
                        </select>
                    </td>
                    <td>
                        <input type="number" class="qty-input input-modern w-20 text-center" value="${productData ? '1' : '1'}" min="1" step="1">
                    </td>
                    <td>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">₹</span>
                            <input type="number" class="rate-input input-modern w-28 pl-7" value="${productData ? productData.selling_price : '0'}" step="0.01" min="0">
                        </div>
                    </td>
                    <td>
                        <div class="amount-display font-semibold text-gray-800">
                            ₹${productData ? formatCurrency(productData.selling_price) : '0.00'}
                        </div>
                    </td>
                    <td>
                        <button class="remove-btn w-8 h-8 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg flex items-center justify-center transition-colors">
                            <i class="fas fa-trash-alt text-sm"></i>
                        </button>
                    </td>
                `;

                // Event listeners
                const productSelect = row.querySelector('.product-select');
                const batchSelect = row.querySelector('.batch-select');
                const qtyInput = row.querySelector('.qty-input');
                const rateInput = row.querySelector('.rate-input');
                const removeBtn = row.querySelector('.remove-btn');
                const productDetails = row.querySelector('.product-details');

                // Product selection
                productSelect.addEventListener('change', function() {
                    const productId = this.value;
                    const product = productsData[productId];

                    if (product) {
                        // Update rate
                        rateInput.value = product.selling_price;

                        // Show product details
                        productDetails.classList.remove('hidden');
                        row.querySelector('.stock-info').textContent = product.stock;
                        row.querySelector('.gst-info').textContent = product.gst_rate + '%';

                        // Populate batches
                        batchSelect.innerHTML = '<option value="">-- Select Batch --</option>';
                        if (product.batches && product.batches.length > 0) {
                            product.batches.forEach(batch => {
                                if (batch.stock > 0) {
                                    const option = document.createElement('option');
                                    option.value = batch.id;
                                    option.textContent =
                                        `${batch.batch_no} (${batch.stock} available)`;
                                    batchSelect.appendChild(option);
                                }
                            });
                        }
                    } else {
                        productDetails.classList.add('hidden');
                        batchSelect.innerHTML = '<option value="">-- Select Batch --</option>';
                    }

                    updateCart();
                });

                // Batch selection
                batchSelect.addEventListener('change', function() {
                    const productId = productSelect.value;
                    const product = productsData[productId];

                    if (product && this.value) {
                        const batch = product.batches.find(b => b.id == this.value);
                        if (batch && batch.selling_price) {
                            rateInput.value = batch.selling_price;
                        }
                    }

                    updateCart();
                });

                // Quantity input
                qtyInput.addEventListener('input', updateCart);

                // Rate input
                rateInput.addEventListener('input', updateCart);

                // Remove button
                removeBtn.addEventListener('click', function() {
                    if (tbody.children.length > 1) {
                        row.remove();
                        updateCart();
                        showNotification('Item Removed', 'Product removed from cart', 'warning');
                    } else {
                        // Reset first row
                        productSelect.value = '';
                        batchSelect.innerHTML = '<option value="">-- Select Batch --</option>';
                        qtyInput.value = '1';
                        rateInput.value = '0';
                        productDetails.classList.add('hidden');
                        updateCart();
                    }
                });

                // If product data is provided, select it
                if (productData && productData.id) {
                    productSelect.value = productData.id;
                    productSelect.dispatchEvent(new Event('change'));
                }

                return row;
            }

            // Add product from grid
            document.querySelectorAll('.product-card').forEach(card => {
                const addBtn = card.querySelector('.add-product-btn');

                addBtn.addEventListener('click', function(e) {
                    e.stopPropagation();

                    if (this.disabled) return;

                    const productId = card.dataset.productId;
                    const productName = card.dataset.productName;
                    const product = productsData[productId];

                    if (!product || product.stock <= 0) {
                        showNotification('Out of Stock', `${productName} is out of stock`, 'error');
                        return;
                    }

                    const productData = {
                        id: productId,
                        name: productName,
                        selling_price: parseFloat(card.dataset.productPrice)
                    };

                    const row = createProductRow(productData);
                    tbody.appendChild(row);
                    updateCart();
                    showNotification('Added to Cart', `${productName} added successfully`);
                });
            });

            // Add empty row
            document.getElementById('add-product-btn').addEventListener('click', function() {
                const row = createProductRow();
                tbody.appendChild(row);
                updateCart();
            });

            // Clear cart
            document.getElementById('clear-cart').addEventListener('click', function() {
                if (tbody.children.length > 0) {
                    while (tbody.firstChild) {
                        tbody.removeChild(tbody.firstChild);
                    }

                    // Add one empty row
                    tbody.appendChild(createProductRow());
                    updateCart();
                    showNotification('Cart Cleared', 'All items removed from cart', 'warning');
                }
            });

            // Complete sale (regular)
            document.getElementById('submit-btn').addEventListener('click', async function() {
                await processSale(false);
            });

            // Thermal print button
            document.getElementById('thermal-print-btn').addEventListener('click', async function() {
                await processSale(true);
            });

            // Print options button
            document.getElementById('print-receipt-btn').addEventListener('click', function() {
                const {
                    itemCount
                } = updateCart();
                if (itemCount === 0) {
                    showNotification('Empty Cart', 'Please add products to cart', 'error');
                    return;
                }
                printOptionsModal.classList.remove('hidden');
            });

            // Print thermal from options
            document.getElementById('print-thermal-btn').addEventListener('click', async function() {
                printOptionsModal.classList.add('hidden');
                await processSale(true);
            });

            // Print A4
            document.getElementById('print-a4-btn').addEventListener('click', async function() {
                printOptionsModal.classList.add('hidden');
                const success = await processSale(false);
                if (success && currentSaleId) {
                    // Open A4 invoice in new tab
                    window.open(`/sales/invoice/${currentSaleId}`, '_blank');
                }
            });

            // Print both
            document.getElementById('print-both-btn').addEventListener('click', async function() {
                printOptionsModal.classList.add('hidden');
                const success = await processSale(true);
                if (success && currentSaleId) {
                    // Open A4 invoice in new tab after thermal print
                    setTimeout(() => {
                        window.open(`/sales/invoice/${currentSaleId}`, '_blank');
                    }, 2000);
                }
            });

            // Close print options
            document.getElementById('close-print-options').addEventListener('click', function() {
                printOptionsModal.classList.add('hidden');
            });

            // Preview receipt
            document.getElementById('preview-receipt-btn').addEventListener('click', function() {
                const {
                    itemCount,
                    totalAmount
                } = updateCart();
                if (itemCount === 0) {
                    showNotification('Empty Cart', 'Please add products to cart', 'error');
                    return;
                }

                const saleData = {
                    customer_name: document.getElementById('customer_name').value || 'Walk-in Customer',
                    payment_method: document.getElementById('payment_method').value,
                    discount: parseFloat(document.getElementById('discount').value) || 0,
                    paid_amount: parseFloat(document.getElementById('paid_amount').value) ||
                        totalAmount,
                    subtotal: cartItems.reduce((sum, item) => sum + item.amount, 0),
                    totalAmount: totalAmount,
                    cgstAmount: (cartItems.reduce((sum, item) => sum + item.amount, 0) * 2.5) / 100,
                    sgstAmount: (cartItems.reduce((sum, item) => sum + item.amount, 0) * 2.5) / 100,
                    balance: totalAmount - (parseFloat(document.getElementById('paid_amount').value) ||
                        totalAmount)
                };

                const receiptHtml = generateThermalReceiptHtml(saleData);
                document.getElementById('receipt-preview-content').innerHTML = receiptHtml;
                receiptPreviewModal.classList.remove('hidden');
            });

            // Direct thermal print from preview
            document.getElementById('direct-print-thermal-btn').addEventListener('click', async function() {
                receiptPreviewModal.classList.add('hidden');
                await processSale(true);
            });

            // Close receipt preview
            document.getElementById('close-receipt-preview').addEventListener('click', function() {
                receiptPreviewModal.classList.add('hidden');
            });

            // Stock alert modal buttons
            document.getElementById('cancel-sale').addEventListener('click', function() {
                stockAlertModal.classList.add('hidden');
            });

            document.getElementById('force-continue').addEventListener('click', async function() {
                stockAlertModal.classList.add('hidden');
                await processSale(false);
            });

            // Listen for print completion message
            window.addEventListener('message', function(event) {
                if (event.data && event.data.type === 'thermal_print_complete') {
                    console.log('Thermal print completed for sale:', event.data.saleId);
                    // Additional actions after print completion can be added here
                }
            });

            // Product search
            document.getElementById('product-search').addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();

                document.querySelectorAll('.product-card').forEach(card => {
                    const productName = card.dataset.productName.toLowerCase();
                    if (productName.includes(searchTerm) || searchTerm === '') {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });

            // Initialize with one empty row
            tbody.appendChild(createProductRow());
            updateCart();

            // Auto-focus on customer name
            document.getElementById('customer_name').focus();
        });
    </script>
</body>

</html>
