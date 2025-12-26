<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockController extends Controller
{
    public function index()
    {
        // Product + Stock Transaction join
        $stocks = DB::table('products')
            ->leftJoin('stock_transactions', 'products.id', '=', 'stock_transactions.product_id')
            ->select(
                'products.id as product_id',
                'products.name',
                DB::raw("COALESCE(SUM(CASE WHEN stock_transactions.type = 'in' THEN stock_transactions.quantity WHEN stock_transactions.type = 'out' THEN -stock_transactions.quantity ELSE 0 END), 0) as closing")
            )
            ->groupBy('products.id', 'products.name')
            ->having('closing', '!=', 0)
            ->get();

        return view('stock.index', compact('stocks'));
    }

    // 🟢 Optional: Stock update method (purchase/sale)
    public function updateStock($productId, $type, $qty)
    {
        DB::table('stock_transactions')->insert([
            'product_id' => $productId,
            'type' => $type, // 'in' or 'out'
            'quantity' => $qty,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
    public function storePurchase(Request $request)
    {
        $data = $request->validate([
            'invoice_no' => 'nullable|string',
            'date'       => 'required|date',
            'items'      => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.rate'       => 'required|numeric|min:0',
            'items.*.batch_no'   => 'nullable|string', // optional
            'note' => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($data) {
                $purchase = Purchase::create([
                    'invoice_no' => $data['invoice_no'] ?? null,
                    'date'       => $data['date'],
                    'total'      => 0,
                    'note'       => $data['note'] ?? null,
                ]);

                $total = 0;

                foreach ($data['items'] as $it) {
                    $amount = $it['quantity'] * $it['rate'];

                    $purchaseItem = PurchaseItem::create([
                        'purchase_id' => $purchase->id,
                        'product_id'  => $it['product_id'],
                        'quantity'    => $it['quantity'],
                        'rate'        => $it['rate'],
                        'amount'      => $amount,
                        'batch_no'    => $it['batch_no'] ?? null,
                    ]);

                    // lock the product row to prevent race conditions
                    $product = Product::where('id', $it['product_id'])->lockForUpdate()->first();
                    if (! $product) {
                        throw new \Exception("Product not found: {$it['product_id']}");
                    }

                    // increase stock (atomic)
                    $this->increaseStock($product, $it['quantity'], 'Purchase', $purchase->id, 'Purchase invoice: ' . $purchase->invoice_no);
                    $total += $amount;
                }

                $purchase->update(['total' => $total]);
            });

            return response()->json(['success' => true, 'message' => 'Purchase saved and stock updated.']);
        } catch (ValidationException $ve) {
            throw $ve;
        } catch (\Exception $e) {
            // log if needed
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Store a new sale (decrease stock).
     */
    public function storeSale(Request $request)
    {
        $data = $request->validate([
            'invoice_no' => 'nullable|string',
            'date'       => 'required|date',
            'items'      => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.rate'       => 'required|numeric|min:0',
            'note' => 'nullable|string',
        ]);

        // business rule: prevent negative stock? set true/false
        $preventNegative = config('stock.prevent_negative', true);

        try {
            DB::transaction(function () use ($data, $preventNegative) {
                $sale = Sale::create([
                    'invoice_no' => $data['invoice_no'] ?? null,
                    'date'       => $data['date'],
                    'total'      => 0,
                    'note'       => $data['note'] ?? null,
                ]);

                $total = 0;

                foreach ($data['items'] as $it) {
                    $amount = $it['quantity'] * $it['rate'];

                    $saleItem = SaleItem::create([
                        'sale_id'    => $sale->id,
                        'product_id' => $it['product_id'],
                        'quantity'   => $it['quantity'],
                        'rate'       => $it['rate'],
                        'amount'     => $amount,
                    ]);

                    // lock the product row
                    $product = Product::where('id', $it['product_id'])->lockForUpdate()->first();
                    if (! $product) {
                        throw new \Exception("Product not found: {$it['product_id']}");
                    }

                    // decrease stock (may throw if insufficient and preventNegative true)
                    $this->decreaseStock($product, $it['quantity'], 'Sale', $sale->id, 'Sale invoice: ' . $sale->invoice_no, $preventNegative);

                    $total += $amount;
                }

                $sale->update(['total' => $total]);
            });

            return response()->json(['success' => true, 'message' => 'Sale saved and stock updated.']);
        } catch (ValidationException $ve) {
            throw $ve;
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Increase product stock and log movement
     *
     * @param Product $product
     * @param int $qty
     * @param string|null $referenceType
     * @param int|null $referenceId
     * @param string|null $note
     * @return void
     */
    protected function increaseStock(Product $product, int $qty, $referenceType = null, $referenceId = null, $note = null)
    {
        if ($qty <= 0) return;

        // use DB atomic increment to avoid race conditions outside transactions
        $product->increment('stock', $qty);

        // create stock movement record
        StockMovement::create([
            'product_id'     => $product->id,
            'type'           => 'in',
            'quantity'       => $qty,
            'reference_type' => $referenceType,
            'reference_id'   => $referenceId,
            'note'           => $note,
        ]);
    }

    /**
     * Decrease product stock and log movement. Throws exception if insufficient stock and $preventNegative is true.
     *
     * @param Product $product
     * @param int $qty
     * @param string|null $referenceType
     * @param int|null $referenceId
     * @param string|null $note
     * @param bool $preventNegative
     * @return void
     * @throws \Exception
     */
    protected function decreaseStock(Product $product, int $qty, $referenceType = null, $referenceId = null, $note = null, $preventNegative = true)
    {
        if ($qty <= 0) return;

        if ($preventNegative && ((int)$product->stock < $qty)) {
            throw new \Exception("Insufficient stock for product id {$product->id}. Available: {$product->stock}, Requested: {$qty}");
        }

        // atomic decrement
        $product->decrement('stock', $qty);

        // create stock movement record
        StockMovement::create([
            'product_id'     => $product->id,
            'type'           => 'out',
            'quantity'       => $qty,
            'reference_type' => $referenceType,
            'reference_id'   => $referenceId,
            'note'           => $note,
        ]);
    }

    /**
     * Optional: Manual adjust stock (admin) - increase or decrease
     */
    public function adjustStock(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer', // positive to increase, negative to decrease
            'note'       => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($data) {
                $product = Product::where('id', $data['product_id'])->lockForUpdate()->first();
                if (! $product) {
                    throw new \Exception("Product not found");
                }

                $qty = (int) $data['quantity'];
                if ($qty === 0) {
                    throw new \Exception("Quantity cannot be zero");
                }

                if ($qty > 0) {
                    $this->increaseStock($product, $qty, 'Adjustment', null, $data['note'] ?? 'Manual increase');
                } else {
                    $preventNegative = config('stock.prevent_negative', true);
                    $this->decreaseStock($product, abs($qty), 'Adjustment', null, $data['note'] ?? 'Manual decrease', $preventNegative);
                }
            });

            return response()->json(['success' => true, 'message' => 'Stock adjusted.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Optional: show product stock and movements
     */
    public function showProductStock($productId)
    {
        $product = Product::with(['stockMovements' => function ($q) {
            $q->latest();
        }])->findOrFail($productId);

        return response()->json([
            'product'  => $product,
            'stock'    => $product->stock,
            'movements' => $product->stockMovements,
        ]);
    }
}
