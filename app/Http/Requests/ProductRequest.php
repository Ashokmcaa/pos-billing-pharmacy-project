<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize()
    {
        // adjust with auth/permissions
        return true;
    }

    public function rules()
    {
        $productId = $this->route('product') ? $this->route('product')->id : null;

        return [
            'name'          => 'required|string|max:191',
            'barcode'       => 'nullable|string|max:191|unique:products,barcode,' . $productId,
            'sku'           => 'nullable|string|max:191|unique:products,sku,' . $productId,
            'category_id'   => 'nullable|exists:categories,id',
            'brand_id'      => 'nullable|exists:brands,id',
            'unit'          => 'nullable|string|max:50',
            'mrp'           => 'required|numeric|min:0',
            'cost_price'    => 'nullable|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'tax_rate'      => 'nullable|numeric|min:0',
            'min_stock'     => 'nullable|integer|min:0',
            'description'   => 'nullable|string',
            'status'        => 'nullable|boolean',
        ];
    }
}
