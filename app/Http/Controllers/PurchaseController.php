<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\StockTransaction;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Batch;
use Illuminate\Support\Facades\Log; // ✅ add this line


use Illuminate\Validation\ValidationException;

class PurchaseController extends Controller
{
    /**
     * Show list of purchases
     */
    public function index()
    {
        // $purchases = Purchase::withCount('items')->latest()->paginate(25);
        $purchases = Purchase::orderBy('purchase_date', 'desc')
            ->paginate(10); // 10 records per page
        return view('purchases.index', compact('purchases'));
    }



    public function create()
    {
        $products = \App\Models\Product::orderBy('name', 'asc')->get();
        $suppliers = \App\Models\Supplier::orderBy('name', 'asc')->get();
        return view('purchases.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_no' => 'nullable|string|max:255',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'purchase_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.batch_id' => 'nullable|integer|exists:batches,id',
            'remarks' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            // compute totals
            $subtotal = 0;
            foreach ($validated['items'] as $it) {
                $subtotal += $it['qty'] * $it['price'];
            }
            $total = $subtotal - ($validated['discount'] ?? 0) + ($validated['tax'] ?? 0);

            // create purchase header
            $purchase = Purchase::create([
                'invoice_no' => $validated['invoice_no'] ?? 'P-' . time(),
                'supplier_id' => $validated['supplier_id'] ?? null,
                'purchase_date' => $validated['purchase_date'],
                'subtotal' => $subtotal,
                'discount' => $validated['discount'] ?? 0,
                'tax' => $validated['tax'] ?? 0,
                'total' => $total,
                'remarks' => $validated['remarks'] ?? null,
            ]);

            // process items
            foreach ($validated['items'] as $it) {
                $productId = $it['product_id'];
                $qty = (int) $it['qty'];
                $price = (float) $it['price'];
                $lineTotal = $qty * $price;

                // create purchase item row
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $productId,
                    'qty' => $qty,
                    'price' => $price,
                    'total' => $lineTotal,
                ]);

                // update product stock with row-lock
                $product = Product::where('id', $productId)->lockForUpdate()->first();
                if (! $product) {
                    throw new \Exception("Product not found: {$productId}");
                }
                $product->increment('stock', $qty);

                // if batch provided, update batch quantity (assumes batches table has qty column)
                if (!empty($it['batch_id'])) {
                    $batch = Batch::where('id', $it['batch_id'])->lockForUpdate()->first();
                    if ($batch) {
                        // ensure batch model has 'qty' column
                        $batch->increment('qty', $qty);
                    }
                }

                // log stock transaction
                StockTransaction::create([
                    'product_id' => $productId,
                    'batch_id' => $it['batch_id'] ?? null,
                    'type' => 'purchase',
                    'quantity' => $qty,
                    'rate' => $price,
                    'remarks' => 'Purchase #' . $purchase->invoice_no,
                ]);
            }
        });

        return redirect()->route('purchases.index')->with('success', 'Purchase saved and stock updated.');
    }









    public function show($id)
    {
        $purchase = Purchase::with('items.product', 'supplier')->findOrFail($id);
        return view('purchases.show', compact('purchase'));
    }

    /**
     * Edit form
     */
    public function edit($id)
    {
        $purchase = Purchase::with('items')->findOrFail($id);
        $products = Product::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        return view('purchases.edit', compact('purchase', 'products', 'suppliers'));
    }

    /**
     * Update purchase:
     * - reverse previous purchase items (decrement stock and add reversal stock_transactions)
     * - delete old items
     * - insert new items and increment stock
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'invoice_no' => 'nullable|string|max:255',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'purchase_date' => 'required|date',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'remarks' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($validated, $id) {
                $purchase = Purchase::with('items')->lockForUpdate()->findOrFail($id);

                // 1) Reverse existing items: decrement stock
                foreach ($purchase->items as $oldItem) {
                    $prod = Product::where('id', $oldItem->product_id)->lockForUpdate()->first();
                    if ($prod) {
                        // decrement stock by old qty
                        $prod->decrement('stock', $oldItem->qty);

                        // log reversal transaction for audit
                        StockTransaction::create([
                            'product_id' => $prod->id,
                            'type' => 'out',
                            'qty' => $oldItem->qty,
                            'reference_type' => 'purchase_reverse',
                            'reference_id' => $purchase->id,
                            'note' => 'Reversal of previous purchase item (update).',
                        ]);
                    }
                }

                // delete old items
                PurchaseItem::where('purchase_id', $purchase->id)->delete();

                // recalc subtotal/total
                $subtotal = 0;
                foreach ($validated['items'] as $it) {
                    $subtotal += $it['qty'] * $it['price'];
                }
                $discount = $validated['discount'] ?? 0;
                $tax = $validated['tax'] ?? 0;
                $total = $validated['total'] ?? ($subtotal - $discount + $tax);

                // update purchase header
                $purchase->update([
                    'invoice_no' => $validated['invoice_no'] ?? $purchase->invoice_no,
                    'supplier_id' => $validated['supplier_id'] ?? $purchase->supplier_id,
                    'purchase_date' => $validated['purchase_date'],
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'tax' => $tax,
                    'total' => $total,
                    'remarks' => $validated['remarks'] ?? $purchase->remarks,
                ]);

                // 2) Insert new items and increase stock
                foreach ($validated['items'] as $it) {
                    $productId = $it['product_id'];
                    $qty = (int)$it['qty'];
                    $price = (float)$it['price'];
                    $lineTotal = $qty * $price;

                    PurchaseItem::create([
                        'purchase_id' => $purchase->id,
                        'product_id' => $productId,
                        'qty' => $qty,
                        'price' => $price,
                        'total' => $lineTotal,
                    ]);

                    $product = Product::where('id', $productId)->lockForUpdate()->first();
                    if (! $product) {
                        throw new \Exception("Product not found: {$productId}");
                    }

                    $product->increment('stock', $qty);

                    StockTransaction::create([
                        'product_id' => $productId,
                        'type' => 'in',
                        'qty' => $qty,
                        'reference_type' => 'purchase',
                        'reference_id' => $purchase->id,
                        'note' => 'Purchase IN (updated).',
                    ]);
                }
            });

            return redirect()->route('purchases.show', $id)->with('success', 'Purchase updated successfully.');
        } catch (ValidationException $ve) {
            throw $ve;
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Error updating purchase: ' . $e->getMessage());
        }
    }

    /**
     * Delete purchase:
     * - reverse items (decrement stock)
     * - delete purchase_items and purchase
     */
    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $purchase = Purchase::with('items')->lockForUpdate()->findOrFail($id);

                // reverse stock for each item
                foreach ($purchase->items as $it) {
                    $product = Product::where('id', $it->product_id)->lockForUpdate()->first();
                    if ($product) {
                        // decrease stock
                        $product->decrement('stock', $it->qty);

                        // log reversal
                        StockTransaction::create([
                            'product_id' => $product->id,
                            'type' => 'out',
                            'qty' => $it->qty,
                            'reference_type' => 'purchase_reverse',
                            'reference_id' => $purchase->id,
                            'note' => 'Purchase deleted - stock reversed.',
                        ]);
                    }
                }

                // delete items and purchase
                PurchaseItem::where('purchase_id', $purchase->id)->delete();
                $purchase->delete();
            });

            return redirect()->route('purchases.index')->with('success', 'Purchase deleted and stock reversed.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error deleting purchase: ' . $e->getMessage());
        }
    }
}
