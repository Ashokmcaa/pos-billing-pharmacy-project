<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    use HasFactory;

    // ✅ Mass assignable fields
    protected $fillable = [
        'product_id',
        'batch_no',
        'expiry_date',
        'stock',
        'quantity',
        'cost_price',
        'selling_price'
    ];

    // ✅ Product relation
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // ✅ Optional: Accessor for formatted expiry date
    public function getFormattedExpiryAttribute()
    {
        return $this->expiry_date ? \Carbon\Carbon::parse($this->expiry_date)->format('d-m-Y') : null;
    }

    // ✅ Optional: Check if batch is expired
    public function getIsExpiredAttribute()
    {
        if (!$this->expiry_date) return false;
        return \Carbon\Carbon::parse($this->expiry_date)->isPast();
    }

    // ✅ Optional: Reduce stock method (used in sales)
    public function reduceStock($quantity)
    {
        if ($this->stock >= $quantity) {
            $this->stock -= $quantity;
            $this->save();
            return true;
        }
        return false;
    }

    // ✅ Optional: Increase stock method (used in purchase / return)
    public function increaseStock($quantity)
    {
        $this->stock += $quantity;
        $this->save();
    }

    protected $casts = [
        'expiry_date' => 'date',
    ];

    public function getAvailableAttribute()
    {
        // If you have reserved_quantity logic, subtract it here
        return (int)$this->stock - (int)($this->reserved_quantity ?? 0);
    }
}
