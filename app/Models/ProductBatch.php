<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductBatch extends Model
{
    use HasFactory;

    protected $table = 'product_batches';

    protected $fillable = [
        'product_id',
        'batch_no',
        'expiry_date',
        'quantity',
        'cost_price',
        'sell_price',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
