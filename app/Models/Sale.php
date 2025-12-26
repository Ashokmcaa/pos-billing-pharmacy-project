<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_no',
        'total_amount',
        'tax',
        'discount',
        'paid_amount',
    ];

    /**
     * Relation: Sale has many Sale Items
     */
    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    /**
     * Helper: Calculate Grand Total (after tax & discount)
     */
    public function getGrandTotalAttribute()
    {
        return ($this->total_amount + $this->tax) - $this->discount;
    }

    /**
     * Auto Generate Invoice Number
     * Example Output: INV-00001, INV-00002 ...
     */
    public static function generateInvoiceNo()
    {
        $last = self::orderBy('id', 'DESC')->first();
        $next = $last ? ($last->id + 1) : 1;
        return 'INV-' . str_pad($next, 5, '0', STR_PAD_LEFT);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class, 'sale_id', 'id');
        // or simply: return $this->hasMany(SaleItem::class);
    }

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];


    // public function payments()
    // {
    //     return $this->belongsToMany(Payment::class, 'sale_payments')->withPivot('amount');
    // }
    public function payments()
    {
        return $this->belongsToMany(\App\Models\Payment::class, 'sale_payments')
            ->withPivot('amount')
            ->withTimestamps();
    }
}
