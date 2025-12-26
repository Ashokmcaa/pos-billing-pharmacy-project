<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'customers';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
    ];

    /**
     * Relationship: A customer has many sales
     */
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
