@extends('layouts.app')

@section('title', 'POS - Billing')

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">

                    {{-- Top controls --}}
                    <div class="d-flex gap-2 mb-3">
                        <input id="barcodeInput" type="text" class="form-control" placeholder="Scan barcode / type SKU (F1)">
                        <input id="productSearch" type="text" class="form-control"
                            placeholder="Search product by name / SKU">
                        <button id="btnAddManual" class="btn btn-outline-secondary">Add Manual Item</button>
                        <button id="btnClearCart" class="btn btn-outline-danger">Clear Cart</button>
                        <button id="btnHold" class="btn btn-outline-warning">Hold (TBD)</button>
                    </div>

                    {{-- Product search suggestions --}}
                    <div id="searchResults" class="list-group position-absolute"
                        style="z-index:1050; max-height:260px; overflow:auto; display:none;"></div>

                    {{-- Cart table --}}
                    <div class="table-responsive">
                        <table class="table table-sm align-middle" id="cartTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:40px">#</th>
                                    <th>Product</th>
                                    <th style="width:90px">Unit</th>
                                    <th style="width:90px">Price</th>
                                    <th style="width:90px">Qty</th>
                                    <th style="width:110px">Discount</th>
                                    <th style="width:110px">Tax</th>
                                    <th style="width:120px" class="text-end">Line Total</th>
                                    <th style="width:60px"></th>
                                </tr>
                            </thead>

                            <tbody id="cartBody">
                                <!-- JS will append rows here -->
                            </tbody>
                        </table>
                    </div>

                    {{-- Quick product buttons (optional) --}}
                    <div class="mt-2">
                        <small class="text-muted">Quick add:</small>
                        @foreach ($products->take(8) as $p)
                            <button class="btn btn-sm btn-outline-primary quick-add-btn"
                                data-id="{{ $p->id }}">{{ Str::limit($p->name, 20) }}</button>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>

        {{-- Right column: totals & payment --}}
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body">

                    <h5 class="mb-3">Invoice</h5>

                    <div class="mb-2">
                        <label class="form-label small">Customer</label>
                        <select id="customerSelect" class="form-select form-select-sm">
                            <option value="">Walk-in Customer</option>
                            @foreach ($customers ?? collect() as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <table class="table table-borderless mb-0">
                        <tr>
                            <th>Subtotal</th>
                            <td class="text-end"><span id="displaySubtotal">0.00</span></td>
                        </tr>
                        <tr>
                            <th>Total Discount</th>
                            <td class="text-end"><span id="displayDiscount">0.00</span></td>
                        </tr>
                        <tr>
                            <th>Total Tax</th>
                            <td class="text-end"><span id="displayTax">0.00</span></td>
                        </tr>
                        <tr class="table-active">
                            <th>Grand Total</th>
                            <td class="text-end fs-4 fw-bold"><span id="displayGrand">0.00</span></td>
                        </tr>
                    </table>

                    <div class="d-grid gap-2 mt-3">
                        <button id="btnOpenPayment" class="btn btn-success btn-lg">Proceed to Payment (F2)</button>
                        <button id="btnQuickCash" class="btn btn-outline-success">Quick Cash (Exact)</button>
                    </div>

                    <div class="mt-3">
                        <small class="text-muted">Shortcuts: F1 barcode, F2 payment</small>
                    </div>

                </div>
            </div>

            {{-- Recent payments / actions --}}
            <div class="card mt-3 shadow-sm">
                <div class="card-body">
                    <h6>Actions</h6>
                    <div class="d-grid gap-2">
                        <button id="btnPrintPreview" class="btn btn-outline-primary btn-sm">Print Preview</button>
                        <button id="btnSaveDraft" class="btn btn-outline-secondary btn-sm">Save Draft (TBD)</button>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <form id="paymentForm" method="POST" action="{{ route('sales.store') }}">
                @csrf
                <input type="hidden" name="cart_data" id="cartDataInput">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Payment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-2">
                            <label class="form-label">Payment Method</label>
                            <select id="paymentMethod" name="payment_method" class="form-select">
                                <option value="cash">Cash</option>
                                <option value="card">Card</option>
                                <option value="upi">UPI</option>
                            </select>
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Amount Tendered</label>
                            <input type="number" step="0.01" id="amountTendered" name="amount_tendered"
                                class="form-control" required>
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Change</label>
                            <input type="text" id="changeDue" class="form-control" readonly>
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Note (optional)</label>
                            <input type="text" name="note" class="form-control">
                        </div>

                        {{-- Hidden extra fields --}}
                        <input type="hidden" name="customer_id" id="customerIdInput">
                        <input type="hidden" name="subtotal" id="subtotalInput">
                        <input type="hidden" name="total_discount" id="totalDiscountInput">
                        <input type="hidden" name="total_tax" id="totalTaxInput">
                        <input type="hidden" name="grand_total" id="grandTotalInput">

                    </div>

                    <div class="modal-footer">
                        <button type="button" id="btnPayCancel" class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="btnPayNow" class="btn btn-primary">Pay & Print</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Print area (hidden) -->
    <div id="printArea" style="display:none;">
        <div id="receiptHtml"></div>
    </div>

@endsection

@push('styles')
    <style>
        /* small UI tweaks for POS */
        #searchResults .list-group-item {
            cursor: pointer;
        }

        .qty-control {
            width: 90px;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }
    </style>
@endpush

@push('scripts')
    <script>
        (function() {
            // --- Prepare products JS map from server data ---
            const PRODUCTS = {
                @foreach ($products as $p)
                    '{{ $p->sku ?? 'P_' . $p->id }}': {
                        id: {{ $p->id }},
                        sku: '{{ addslashes($p->sku ?? '') }}',
                        name: '{{ addslashes($p->name) }}',
                        price: {{ (float) $p->price }},
                        mrp: {{ (float) ($p->mrp ?? 0) }},
                        unit: '{{ addslashes($p->unit ?? '') }}',
                        stock: {{ isset($p->stock) ? (int) $p->stock : 'null' }}
                    },
                @endforeach
            };

            // also allow lookup by id
            const PRODUCTS_BY_ID = {
                @foreach ($products as $p)
                    '{{ $p->id }}': {
                        id: {{ $p->id }},
                        sku: '{{ addslashes($p->sku ?? '') }}',
                        name: '{{ addslashes($p->name) }}',
                        price: {{ (float) $p->price }},
                        mrp: {{ (float) ($p->mrp ?? 0) }},
                        unit: '{{ addslashes($p->unit ?? '') }}',
                        stock: {{ isset($p->stock) ? (int) $p->stock : 'null' }}
                    },
                @endforeach
            };

            // Cart array
            let cart = [];

            // Utilities
            function fmt(v) {
                return parseFloat(parseFloat(v || 0).toFixed(2));
            }

            function money(v) {
                return fmt(v).toFixed(2);
            }

            // DOM refs
            const barcodeInput = document.getElementById('barcodeInput');
            const productSearch = document.getElementById('productSearch');
            const searchResults = document.getElementById('searchResults');
            const cartBody = document.getElementById('cartBody');

            const displaySubtotal = document.getElementById('displaySubtotal');
            const displayDiscount = document.getElementById('displayDiscount');
            const displayTax = document.getElementById('displayTax');
            const displayGrand = document.getElementById('displayGrand');

            const btnOpenPayment = document.getElementById('btnOpenPayment');
            const paymentModalEl = document.getElementById('paymentModal');
            const paymentModal = new bootstrap.Modal(paymentModalEl);
            const amountTendered = document.getElementById('amountTendered');
            const changeDue = document.getElementById('changeDue');

            const customerSelect = document.getElementById('customerSelect');
            const customerIdInput = document.getElementById('customerIdInput');

            // --- Add product to cart (by product object) ---
            function addToCart(product, qty = 1) {
                // if already exists, increase qty
                const existing = cart.find(c => c.product_id === product.id);
                if (existing) {
                    existing.qty += qty;
                } else {
                    cart.push({
                        product_id: product.id,
                        sku: product.sku,
                        name: product.name,
                        unit: product.unit || '',
                        unit_price: fmt(product.price || 0),
                        qty: qty,
                        discount: 0,
                        tax: 0 // percentage
                    });
                }
                renderCart();
            }

            // --- Render cart table ---
            function renderCart() {
                cartBody.innerHTML = '';
                cart.forEach((item, idx) => {
                    const lineNet = fmt(item.unit_price * item.qty);
                    const lineDiscount = fmt(item.discount || 0);
                    const taxable = Math.max(0, lineNet - lineDiscount);
                    const taxAmount = fmt((taxable * (item.tax || 0)) / 100);
                    const lineTotal = fmt(taxable + taxAmount);

                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                <td>${idx+1}</td>
                <td>
                    <div><strong>${escapeHtml(item.name)}</strong></div>
                    <div class="text-muted small">${item.sku}</div>
                </td>
                <td class="text-center">${escapeHtml(item.unit)}</td>
                <td><input type="number" min="0" step="0.01" class="form-control form-control-sm unit-price" data-idx="${idx}" value="${money(item.unit_price)}"></td>
                <td>
                    <div class="input-group input-group-sm">
                        <button class="btn btn-outline-secondary btn-decr" data-idx="${idx}" type="button">-</button>
                        <input type="number" min="0" step="1" class="form-control form-control-sm text-center qty-control qty-input" data-idx="${idx}" value="${item.qty}">
                        <button class="btn btn-outline-secondary btn-incr" data-idx="${idx}" type="button">+</button>
                    </div>
                </td>
                <td><input type="number" min="0" step="0.01" class="form-control form-control-sm discount-input" data-idx="${idx}" value="${money(item.discount)}"></td>
                <td><input type="number" min="0" step="0.01" class="form-control form-control-sm tax-input" data-idx="${idx}" value="${money(item.tax)}"></td>
                <td class="text-end align-middle"><strong class="line-total" data-idx="${idx}">${money(lineTotal)}</strong></td>
                <td class="text-center">
                    <button class="btn btn-sm btn-danger remove-item" data-idx="${idx}" type="button"><i class="bi bi-trash"></i></button>
                </td>
            `;
                    cartBody.appendChild(tr);
                });

                attachCartListeners();
                recalcTotals();
            }

            // --- Recalculate totals ---
            function recalcTotals() {
                let subtotal = 0,
                    totalDiscount = 0,
                    totalTax = 0,
                    grandTotal = 0;
                cart.forEach(item => {
                    const lineNet = fmt(item.unit_price * item.qty);
                    const lineDiscount = fmt(item.discount || 0);
                    const taxable = Math.max(0, lineNet - lineDiscount);
                    const taxAmount = fmt((taxable * (item.tax || 0)) / 100);
                    const lineTotal = fmt(taxable + taxAmount);

                    subtotal += lineNet;
                    totalDiscount += lineDiscount;
                    totalTax += taxAmount;
                    grandTotal += lineTotal;
                });

                displaySubtotal.textContent = money(subtotal);
                displayDiscount.textContent = money(totalDiscount);
                displayTax.textContent = money(totalTax);
                displayGrand.textContent = money(grandTotal);

                // sync hidden fields for payment form when opened
                document.getElementById('subtotalInput').value = money(subtotal);
                document.getElementById('totalDiscountInput').value = money(totalDiscount);
                document.getElementById('totalTaxInput').value = money(totalTax);
                document.getElementById('grandTotalInput').value = money(grandTotal);
            }

            // --- Attach listeners for cart controls ---
            function attachCartListeners() {
                // qty incr/decr
                document.querySelectorAll('.btn-incr').forEach(btn => {
                    btn.onclick = () => {
                        const i = +btn.dataset.idx;
                        cart[i].qty = (cart[i].qty || 0) + 1;
                        renderCart();
                    };
                });
                document.querySelectorAll('.btn-decr').forEach(btn => {
                    btn.onclick = () => {
                        const i = +btn.dataset.idx;
                        cart[i].qty = Math.max(0, (cart[i].qty || 0) - 1);
                        // remove if zero
                        if (cart[i].qty === 0) {
                            cart.splice(i, 1);
                        }
                        renderCart();
                    };
                });

                // qty input change
                document.querySelectorAll('.qty-input').forEach(inp => {
                    inp.oninput = () => {
                        const i = +inp.dataset.idx;
                        cart[i].qty = Math.max(0, parseInt(inp.value || 0));
                        renderCart();
                    };
                });

                // unit price change
                document.querySelectorAll('.unit-price').forEach(inp => {
                    inp.oninput = () => {
                        const i = +inp.dataset.idx;
                        cart[i].unit_price = fmt(inp.value);
                        renderCart();
                    };
                });

                // discount change
                document.querySelectorAll('.discount-input').forEach(inp => {
                    inp.oninput = () => {
                        const i = +inp.dataset.idx;
                        cart[i].discount = fmt(inp.value);
                        renderCart();
                    };
                });

                // tax change
                document.querySelectorAll('.tax-input').forEach(inp => {
                    inp.oninput = () => {
                        const i = +inp.dataset.idx;
                        cart[i].tax = fmt(inp.value);
                        renderCart();
                    };
                });

                // remove item
                document.querySelectorAll('.remove-item').forEach(btn => {
                    btn.onclick = () => {
                        const i = +btn.dataset.idx;
                        cart.splice(i, 1);
                        renderCart();
                    };
                });
            }

            // --- Search / barcode handlers ---
            barcodeInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    const val = this.value.trim();
                    if (!val) return;
                    lookupAndAdd(val);
                    this.value = '';
                    e.preventDefault();
                }
            });

            // quick add buttons
            document.querySelectorAll('.quick-add-btn').forEach(b => {
                b.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const p = PRODUCTS_BY_ID[id];
                    if (p) addToCart(p, 1);
                });
            });

            // productSearch typeahead
            productSearch.addEventListener('input', function() {
                const q = this.value.trim().toLowerCase();
                if (!q) {
                    searchResults.style.display = 'none';
                    return;
                }
                const matches = [];
                Object.values(PRODUCTS_BY_ID).forEach(p => {
                    if (p.name.toLowerCase().includes(q) || (p.sku && p.sku.toLowerCase().includes(
                            q))) {
                        matches.push(p);
                    }
                });
                renderSearchResults(matches.slice(0, 10));
            });

            productSearch.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    const first = searchResults.querySelector('.list-group-item');
                    if (first) {
                        first.click();
                    }
                    e.preventDefault();
                }
            });

            function renderSearchResults(items) {
                searchResults.innerHTML = '';
                if (items.length === 0) {
                    searchResults.style.display = 'none';
                    return;
                }
                items.forEach(p => {
                    const el = document.createElement('a');
                    el.className = 'list-group-item list-group-item-action';
                    el.textContent = `${p.name} ${p.sku ? ' | ' + p.sku : ''} — ₹${money(p.price)}`;
                    el.onclick = () => {
                        addToCart(p, 1);
                        productSearch.value = '';
                        searchResults.style.display = 'none';
                    };
                    searchResults.appendChild(el);
                });
                // position below input
                const rect = productSearch.getBoundingClientRect();
                searchResults.style.top = (rect.bottom + window.scrollY) + 'px';
                searchResults.style.left = (rect.left + window.scrollX) + 'px';
                searchResults.style.width = rect.width + 'px';
                searchResults.style.display = 'block';
            }

            // click outside to hide suggestions
            document.addEventListener('click', function(e) {
                if (!productSearch.contains(e.target) && !searchResults.contains(e.target)) {
                    searchResults.style.display = 'none';
                }
            });

            // Lookup by SKU or product id or custom SKU key (map keys)
            function lookupAndAdd(key) {
                key = String(key).trim();
                // try SKU map
                if (PRODUCTS[key]) {
                    addToCart(PRODUCTS[key], 1);
                    return true;
                }
                // try id
                if (PRODUCTS_BY_ID[key]) {
                    addToCart(PRODUCTS_BY_ID[key], 1);
                    return true;
                }
                // try search by SKU or name
                const found = Object.values(PRODUCTS_BY_ID).find(p => (p.sku && p.sku === key) || p.name
                    .toLowerCase() === key.toLowerCase());
                if (found) {
                    addToCart(found, 1);
                    return true;
                }
                // not found
                alert('Product not found: ' + key);
                return false;
            }

            // manual add
            document.getElementById('btnAddManual').addEventListener('click', function() {
                const name = prompt('Product name');
                if (!name) return;
                const price = parseFloat(prompt('Unit price', '0') || 0);
                const qty = parseInt(prompt('Qty', '1') || 1);
                const manual = {
                    id: 'm_' + Date.now(),
                    sku: '',
                    name: name,
                    price: price,
                    unit: '',
                    mrp: price
                };
                addToCart(manual, qty);
            });

            // clear cart
            document.getElementById('btnClearCart').addEventListener('click', function() {
                if (!confirm('Clear cart?')) return;
                cart = [];
                renderCart();
            });

            // open payment
            btnOpenPayment.addEventListener('click', function() {
                if (cart.length === 0) {
                    alert('Cart is empty');
                    return;
                }
                // sync hidden inputs
                document.getElementById('cartDataInput').value = JSON.stringify(cart);
                customerIdInput.value = customerSelect.value || '';
                amountTendered.value = '';
                changeDue.value = '';
                paymentModal.show();
            });

            // quick cash: set amount tendered to exact grand total and submit
            document.getElementById('btnQuickCash').addEventListener('click', function() {
                if (cart.length === 0) {
                    alert('Cart is empty');
                    return;
                }
                const grand = parseFloat(displayGrand.textContent || 0);
                document.getElementById('cartDataInput').value = JSON.stringify(cart);
                customerIdInput.value = customerSelect.value || '';
                document.getElementById('amountTendered').value = money(grand);
                // open modal and auto-submit after small delay to let change calc run
                paymentModal.show();
            });

            // calculate change on tendered input
            amountTendered.addEventListener('input', function() {
                const tender = fmt(this.value);
                const grand = fmt(displayGrand.textContent);
                const change = Math.max(0, tender - grand);
                changeDue.value = money(change);
            });

            // on payment form submit: basic validation & submit
            document.getElementById('paymentForm').addEventListener('submit', function(e) {
                if (cart.length === 0) {
                    e.preventDefault();
                    alert('Cart empty');
                    return;
                }
                // set cart_data hidden
                document.getElementById('cartDataInput').value = JSON.stringify(cart);
                // allow submit to server (form action)
                // optionally, you could do AJAX and print receipt on success
            });

            // print preview
            document.getElementById('btnPrintPreview').addEventListener('click', function() {
                if (cart.length === 0) {
                    alert('Cart empty');
                    return;
                }
                showPrintPreview();
            });

            // Print HTML generation
            function showPrintPreview() {
                let html = `<div style="font-family:monospace; width:300px;">`;
                html += `<h3 style="text-align:center;">POS Store</h3>`;
                html += `<div>Invoice: ${new Date().toLocaleString()}</div>`;
                html += `<hr>`;
                cart.forEach(i => {
                    const lineNet = fmt(i.unit_price * i.qty);
                    const lineDiscount = fmt(i.discount || 0);
                    const taxable = Math.max(0, lineNet - lineDiscount);
                    const taxAmt = fmt((taxable * (i.tax || 0)) / 100);
                    const lineTotal = fmt(taxable + taxAmt);
                    html +=
                        `<div style="display:flex; justify-content:space-between;"><div>${escapeHtml(i.name)} x ${i.qty}</div><div>₹${money(lineTotal)}</div></div>`;
                });
                html += `<hr>`;
                html +=
                    `<div style="display:flex; justify-content:space-between;"><div>Subtotal</div><div>₹${displaySubtotal.textContent}</div></div>`;
                html +=
                    `<div style="display:flex; justify-content:space-between;"><div>Discount</div><div>₹${displayDiscount.textContent}</div></div>`;
                html +=
                    `<div style="display:flex; justify-content:space-between;"><div>Tax</div><div>₹${displayTax.textContent}</div></div>`;
                html +=
                    `<div style="display:flex; justify-content:space-between; font-weight:bold; font-size:1.1em;"><div>Grand Total</div><div>₹${displayGrand.textContent}</div></div>`;
                html += `<hr>`;
                html += `<div style="text-align:center;">Thank you!</div>`;
                html += `</div>`;

                const w = window.open('', '_blank', 'width=400,height=600');
                w.document.write(html);
                w.document.close();
                w.focus();
                // Optional: auto print
                // w.print();
            }

            // Keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                if (e.key === 'F1') {
                    e.preventDefault();
                    barcodeInput.focus();
                    barcodeInput.select();
                }
                if (e.key === 'F2') {
                    e.preventDefault();
                    btnOpenPayment.click();
                }
            });

            // Escape HTML helper
            function escapeHtml(unsafe) {
                return (unsafe + '')
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;")
                    .replace(/"/g, "&quot;")
                    .replace(/'/g, "&#039;");
            }

            // small helper to escape string in blade JS (server side)
            function addslashes(str) {
                return (str + '').replace(/[\\"']/g, '\\$&').replace(/\u0000/g, '\\0');
            }

            // initial render (empty)
            renderCart();

        })();
    </script>
@endpush
