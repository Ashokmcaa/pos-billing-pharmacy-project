{{-- resources/views/sales/pay.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4">
        <h2 class="text-2xl font-semibold mb-4">Pay Sale — Invoice: {{ $sale->invoice_no ?? $sale->id }}</h2>

        <div class="bg-white shadow rounded p-4 mb-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Total Amount</label>
                    <div id="total-amount" class="text-xl font-bold">₹ {{ number_format((float) $sale->total_amount, 2) }}
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Remaining</label>
                    <div id="remaining-amount" class="text-xl font-bold text-red-600">₹
                        {{ number_format((float) $sale->total_amount, 2) }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white shadow rounded p-4 mb-4">
            <h3 class="font-medium mb-2">Split Payments</h3>

            <table class="w-full table-auto mb-3" id="payments-table">
                <thead>
                    <tr class="text-left">
                        <th class="pr-2">Method</th>
                        <th class="pr-2">Amount</th>
                        <th class="pr-2">Meta (optional)</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <!-- initial row -->
                    <tr>
                        <td>
                            <select class="form-control method-input" style="min-width:140px">
                                <option value="cash">Cash</option>
                                <option value="card">Card</option>
                                <option value="upi">UPI</option>
                                <option value="wallet">Wallet</option>
                            </select>
                        </td>
                        <td>
                            <input type="number" min="0" step="0.01" class="form-control amount-input"
                                placeholder="0.00" value="{{ number_format((float) $sale->total_amount, 2) }}">
                        </td>
                        <td>
                            <input type="text" class="form-control meta-input"
                                placeholder="card last4 / wallet id / upi vpa">
                        </td>
                        <td>
                            <button type="button" class="btn-remove-row btn btn-danger">Remove</button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="flex gap-2 mb-4">
                <button id="add-row" class="btn btn-primary">Add Payment Row</button>
                <button id="auto-fill-cash" class="btn btn-secondary">Fill Remaining as Cash</button>
            </div>

            <div id="validation-msg" class="text-sm text-red-600 mb-2" style="display:none;"></div>

            <div class="flex gap-2">
                <button id="submit-payments" class="btn btn-success">Submit Payments</button>
                <a href="{{ url()->previous() }}" class="btn btn-light">Cancel</a>
            </div>
        </div>

        {{-- optional debug area --}}
        <pre id="debug-output" style="display:none; background:#f8f8f8; padding:10px;"></pre>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const saleId = @json($sale->id);
            const totalAmount = parseFloat(@json((float) $sale->total_amount));
            const tableBody = document.querySelector('#payments-table tbody');
            const remainingEl = document.getElementById('remaining-amount');
            const validationMsg = document.getElementById('validation-msg');
            const debugOutput = document.getElementById('debug-output');

            function formatMoney(n) {
                return '₹ ' + Number(n).toFixed(2);
            }

            function getRows() {
                return Array.from(tableBody.querySelectorAll('tr'));
            }

            function calcSum() {
                const rows = getRows();
                let sum = 0;
                rows.forEach(row => {
                    const val = parseFloat(row.querySelector('.amount-input').value || 0);
                    sum += isNaN(val) ? 0 : val;
                });
                return parseFloat(sum.toFixed(2));
            }

            function updateRemaining() {
                const sum = calcSum();
                const rem = parseFloat((totalAmount - sum).toFixed(2));
                remainingEl.textContent = formatMoney(Math.max(rem, 0));
                if (rem < 0) {
                    remainingEl.classList.add('text-red-600');
                } else {
                    remainingEl.classList.remove('text-red-600');
                }
                return rem;
            }

            function attachRowEvents(row) {
                const amountInput = row.querySelector('.amount-input');
                const removeBtn = row.querySelector('.btn-remove-row');

                amountInput.addEventListener('input', () => {
                    validationMsg.style.display = 'none';
                    updateRemaining();
                });

                removeBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    if (getRows().length === 1) {
                        // if only one row, clear it
                        row.querySelector('.amount-input').value = '';
                    } else {
                        row.remove();
                    }
                    validationMsg.style.display = 'none';
                    updateRemaining();
                });
            }

            // initial attach
            getRows().forEach(r => attachRowEvents(r));
            updateRemaining();

            // add row
            document.getElementById('add-row').addEventListener('click', function(e) {
                e.preventDefault();
                const tr = document.createElement('tr');
                tr.innerHTML = `
            <td>
                <select class="form-control method-input" style="min-width:140px">
                    <option value="cash">Cash</option>
                    <option value="card">Card</option>
                    <option value="upi">UPI</option>
                    <option value="wallet">Wallet</option>
                </select>
            </td>
            <td>
                <input type="number" min="0" step="0.01" class="form-control amount-input" placeholder="0.00">
            </td>
            <td>
                <input type="text" class="form-control meta-input" placeholder="card last4 / wallet id / upi vpa">
            </td>
            <td>
                <button type="button" class="btn-remove-row btn btn-danger">Remove</button>
            </td>
        `;
                tableBody.appendChild(tr);
                attachRowEvents(tr);
                updateRemaining();
            });

            // auto fill remaining as cash
            document.getElementById('auto-fill-cash').addEventListener('click', function(e) {
                e.preventDefault();
                const rem = updateRemaining();
                if (rem <= 0) return;
                // if any empty cash row exists fill it, else add new
                const rows = getRows();
                let filled = false;
                for (const row of rows) {
                    const method = row.querySelector('.method-input').value;
                    const amountInput = row.querySelector('.amount-input');
                    if (method === 'cash' && (!amountInput.value || parseFloat(amountInput.value) === 0)) {
                        amountInput.value = rem.toFixed(2);
                        filled = true;
                        break;
                    }
                }
                if (!filled) {
                    document.getElementById('add-row').click();
                    const lastRow = getRows().slice(-1)[0];
                    lastRow.querySelector('.method-input').value = 'cash';
                    lastRow.querySelector('.amount-input').value = rem.toFixed(2);
                    attachRowEvents(lastRow);
                }
                updateRemaining();
            });

            // submit
            document.getElementById('submit-payments').addEventListener('click', async function(e) {
                e.preventDefault();
                validationMsg.style.display = 'none';
                const sum = calcSum();
                if (Math.abs(sum - totalAmount) > 0.001) {
                    validationMsg.textContent =
                        'Payment amounts must equal total amount. Current sum: ' + formatMoney(sum);
                    validationMsg.style.display = 'block';
                    return;
                }

                // build payload
                const payload = {
                    payments: getRows().map(row => ({
                        method: row.querySelector('.method-input').value,
                        amount: parseFloat(row.querySelector('.amount-input').value ||
                            0),
                        meta: (() => {
                            const m = row.querySelector('.meta-input').value ||
                                null;
                            return m ? {
                                note: m
                            } : null;
                        })()
                    }))
                };

                // optional debug
                debugOutput.style.display = 'block';
                debugOutput.textContent = 'Sending payload: ' + JSON.stringify(payload, null, 2);

                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content');

                    const res = await fetch(`/api/sales/${saleId}/pay`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: JSON.stringify(payload)
                    });

                    const json = await res.json();
                    debugOutput.textContent += '\n\nResponse:\n' + JSON.stringify(json, null, 2);

                    if (!res.ok) {
                        validationMsg.textContent = json.error || json.message || 'Payment failed';
                        validationMsg.style.display = 'block';
                        return;
                    }

                    // success — redirect or show success
                    alert('Payment successful');
                    window.location.href = `/sales/${saleId}`; // adjust to your route
                } catch (err) {
                    console.error(err);
                    validationMsg.textContent = 'Network error. See console.';
                    validationMsg.style.display = 'block';
                }
            });
        });
    </script>
@endsection
