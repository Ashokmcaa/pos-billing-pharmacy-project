<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id',
        'product_id',
        'batch_id',
        'quantity',
        'rate',
        'amount',
    ];

    /**
     * Relations
     */

    // Purchase belongs to Purchase master
    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    // Product belongs to Product master
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Batch belongs to batch master (expiry & batch-wise stock)
    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }
}
