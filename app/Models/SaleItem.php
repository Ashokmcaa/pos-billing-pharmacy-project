<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    protected $fillable = [
        'sale_id',
        'product_id',
        'batch_id',
        'qty',
        'price',
        'discount',
        'total',
    ];

    // Relationship with Sale
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    // Relationship with Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Relationship with Batch
    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }
}
