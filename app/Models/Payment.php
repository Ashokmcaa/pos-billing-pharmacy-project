<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['payment_no', 'method', 'amount', 'status', 'meta', 'user_id'];
    protected $casts = ['meta' => 'array', 'amount' => 'decimal:2'];
    public function sales()
    {
        return $this->belongsToMany(\App\Models\Sale::class, 'sale_payments')
            ->withPivot('amount')
            ->withTimestamps();
    }
}
