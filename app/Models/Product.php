<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Brand;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'image',
        'code',

        'barcode',
        'category_id',
        'brand_id',
        'unit',
        'mrp',
        'cost_price',
        'selling_price',
        'tax_rate',

        'stock',
        'min_stock',
        'description',
        'status',
        'is_Active',
        'sku',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function batches()
    {
        return $this->hasMany(Batch::class, 'product_id');
    }

    public function lowStockDashboard()
    {
        $lowStockProducts = Product::select('products.*')
            ->selectSub(function ($query) {
                $query->from('batches')
                    ->selectRaw('COALESCE(SUM(stock),0)')
                    ->whereColumn('products.id', 'batches.product_id');
            }, 'available_stock')
            ->get()
            ->filter(function ($product) {
                return $product->available_stock <= ($product->min_stock ?? 0);
            })
            ->sortBy('available_stock')
            ->take(10);

        return view('dashboard.low_stock', compact('lowStockProducts'));
    }
}
