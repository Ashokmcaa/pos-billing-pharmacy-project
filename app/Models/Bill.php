<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = ['bill_no', 'bill_date', 'subtotal', 'discount', 'tax', 'total'];

    public function items()
    {
        return $this->hasMany(BillItem::class);
    }
}
