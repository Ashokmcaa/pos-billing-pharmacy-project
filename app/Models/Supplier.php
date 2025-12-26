<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'gstin',        // optional, pharmacy may need GSTIN
        'opening_balance',
        'notes',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
    ];

    /**
     * Supplier -> Purchases (one-to-many)
     */
    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    /**
     * Compute current ledger balance (sum of purchases minus payments).
     * Assumes Purchase has 'total_amount' and Payments tracked elsewhere.
     * This is a convenience accessor — adjust as per your payments schema.
     */
    public function getTotalPurchasesAttribute()
    {
        return $this->purchases()->sum('total_amount');
    }

    /**
     * Example: if you have SupplierPayment model:
     * public function payments() { return $this->hasMany(SupplierPayment::class); }
     * public function getBalanceAttribute() {
     *     return ($this->opening_balance ?? 0) + $this->total_purchases - $this->payments()->sum('amount');
     * }
     */
}
