<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Class Purchase
 *
 * Usage:
 *  Purchase::createWithItems($dataArray);
 *
 * $dataArray example:
 * [
 *   'invoice_no' => 'P1001', // optional - will be auto-generated if null
 *   'supplier_id' => 1,      // optional
 *   'purchase_date' => '2025-11-12',
 *   'subtotal' => 1000,
 *   'discount' => 0,
 *   'tax' => 0,
 *   'total' => 1000,
 *   'remarks' => 'Optional note',
 *   'items' => [
 *       ['product_id' => 1, 'qty' => 5, 'price' => 100],
 *       ['product_id' => 2, 'qty' => 2, 'price' => 150],
 *   ]
 * ]
 */
class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_no',
        'supplier_id',
        'purchase_date',
        'subtotal',
        'discount',
        'tax',
        'total',
        'remarks',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    /**
     * Relations
     */
    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Booted: auto-generate invoice_no if not provided.
     */
    protected static function booted()
    {
        static::creating(function ($purchase) {
            if (empty($purchase->invoice_no)) {
                // simple invoice generator: P-<timestamp>-<random4>
                $purchase->invoice_no = 'P-' . date('YmdHis') . '-' . strtoupper(Str::random(4));
            }
        });
    }

    /**
     * Create purchase with items and update stock atomically.
     *
     * This method:
     *  - Validates shape expected (not strict)
     *  - Creates purchase row
     *  - Inserts purchase_items
     *  - Increments Product::stock and creates StockTransaction rows
     *
     * @param array $data  (see top of file for example structure)
     * @return Purchase
     * @throws \Exception
     */
    public static function createWithItems(array $data): Purchase
    {
        // Basic shape validation (throw meaningful exceptions where missing)
        if (empty($data['items']) || !is_array($data['items'])) {
            throw new \InvalidArgumentException('Purchase items are required.');
        }

        return DB::transaction(function () use ($data) {

            // Calculate totals if not provided
            $subtotal = $data['subtotal'] ?? 0;
            $computedSubtotal = 0;
            foreach ($data['items'] as $it) {
                $qty = (int) ($it['qty'] ?? 0);
                $price = (float) ($it['price'] ?? 0);
                $computedSubtotal += $qty * $price;
            }
            // prefer provided subtotal, otherwise computed
            $subtotal = $subtotal ?: $computedSubtotal;

            $discount = $data['discount'] ?? 0;
            $tax = $data['tax'] ?? 0;
            $total = $data['total'] ?? ($subtotal - $discount + $tax);

            // create purchase header
            $purchase = self::create([
                'invoice_no'   => $data['invoice_no'] ?? null,
                'supplier_id'  => $data['supplier_id'] ?? null,
                'purchase_date' => $data['purchase_date'] ?? now()->toDateString(),
                'subtotal'     => $subtotal,
                'discount'     => $discount,
                'tax'          => $tax,
                'total'        => $total,
                'remarks'      => $data['remarks'] ?? null,
            ]);

            // iterate items and create purchase_items + stock updates
            foreach ($data['items'] as $it) {
                $productId = (int) ($it['product_id'] ?? 0);
                $qty = (int) ($it['qty'] ?? 0);
                $price = (float) ($it['price'] ?? 0);
                $lineTotal = $qty * $price;

                // insert purchase item
                $purchase->items()->create([
                    'product_id' => $productId,
                    'qty' => $qty,
                    'price' => $price,
                    'total' => $lineTotal,
                ]);

                if ($productId && $qty > 0) {
                    // lock product row to prevent race
                    $product = Product::where('id', $productId)->lockForUpdate()->first();
                    if (! $product) {
                        throw new \Exception("Product not found (id: {$productId})");
                    }

                    // increment stock atomically (uses SQL increment)
                    $product->increment('stock', $qty);

                    // create stock transaction log (assumes StockTransaction model)
                    StockTransaction::create([
                        'product_id' => $productId,
                        'type' => 'in',
                        'qty' => $qty,
                        'reference_type' => 'purchase',
                        'reference_id' => $purchase->id,
                        'note' => 'Purchase IN - invoice ' . $purchase->invoice_no,
                    ]);
                }
            }

            return $purchase;
        });
    }
    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }
}
