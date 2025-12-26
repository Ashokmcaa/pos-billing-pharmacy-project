<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class StockTransaction extends Model
{
    use HasFactory;

    // --- Constants for readability
    public const TYPE_IN = 'in';
    public const TYPE_OUT = 'out';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'stock_transactions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'product_id',
        'batch_id',
        'quantity',              // store as positive integer
        'type',             // 'in' or 'out'
        'reference_type',   // polymorphic reference - class name
        'reference_id',
        'note',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'product_id'     => 'integer',
        'batch_id'       => 'integer',
        'quantity'            => 'integer',
        'reference_id'   => 'integer',
    ];

    /**
     * Boot method to normalize values before saving.
     */
    protected static function boot()
    {
        parent::boot();


        static::saving(function (StockTransaction $tx) {
            // Normalize type
            $tx->type = strtolower($tx->type ?? self::TYPE_IN);
            if (!in_array($tx->type, [self::TYPE_IN, self::TYPE_OUT])) {
                $tx->type = self::TYPE_IN;
            }



            $tx->quantity = (int) abs($tx->quantity);

            // reference_type: allow class name or short string, normalize to full class if needed
            // (Optional) leave as provided.
        });
    }

    // ----------------------
    // Relationships
    // ----------------------

    /**
     * Product relation.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Batch relation (nullable).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    /**
     * Polymorphic reference relation.
     * Example: purchase, sale, adjustment models.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function reference()
    {
        // Uses reference_type and reference_id fields
        return $this->morphTo(__FUNCTION__, 'reference_type', 'reference_id');
    }


    public function getSignedQtyAttribute(): int
    {
        return ($this->type === self::TYPE_OUT) ? -abs($this->quantity) : abs($this->quantity);
    }

    /**
     * Human readable description of transaction.
     *
     * @return string
     */
    public function getDescriptionAttribute(): string
    {
        $ref = $this->reference_type ? class_basename($this->reference_type) : 'manual';
        $refId = $this->reference_id ? "#{$this->reference_id}" : '';
        $sign = $this->type === self::TYPE_OUT ? '-' : '+';
        return sprintf('%s%s %s%s', $sign, $this->quantity, $ref, $refId);
    }

    // ----------------------
    // Query Scopes
    // ----------------------

    /**
     * Scope only 'in' transactions.
     */
    public function scopeIn($query)
    {
        return $query->where('type', self::TYPE_IN);
    }

    /**
     * Scope only 'out' transactions.
     */
    public function scopeOut($query)
    {
        return $query->where('type', self::TYPE_OUT);
    }

    /**
     * Scope transactions for a specific product (optional batch).
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $productId
     * @param int|null $batchId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForProduct($query, int $productId, int $batchId = null)
    {
        $query->where('product_id', $productId);
        if (!is_null($batchId)) {
            $query->where('batch_id', $batchId);
        }
        return $query;
    }


    public static function getCurrentStock(int $productId, int $batchId = null): int
    {
        $query = static::where('product_id', $productId);

        if (!is_null($batchId)) {
            $query->where('batch_id', $batchId);
        }


        $raw = $query->selectRaw("
            SUM(
                CASE WHEN `type` = ? THEN `quantity`
                     WHEN `type` = ? THEN -`quantity`
                     ELSE `quantity`
                END
            ) as stock_sum
        ", [self::TYPE_IN, self::TYPE_OUT])->first();

        return (int) ($raw->stock_sum ?? 0);
    }


    public static function record(
        int $productId,
        int $quantity,
        string $type = self::TYPE_IN,
        string $referenceType = null,
        int $referenceId = null,
        int $batchId = null,
        string $note = null
    ): self {
        return static::create([
            'product_id'     => $productId,
            'batch_id'       => $batchId,
            'quantity'            => abs($quantity),
            'type'           => $type,
            'reference_type' => $referenceType,
            'reference_id'   => $referenceId,
            'note'           => $note,
        ]);
    }
}
