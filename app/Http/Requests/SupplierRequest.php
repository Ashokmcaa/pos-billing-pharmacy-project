<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SupplierRequest extends FormRequest
{
    public function authorize()
    {
        // adjust per auth/permissions
        return true;
    }

    public function rules()
    {
        return [
            'name'            => 'required|string|max:191',
            'phone'           => 'nullable|string|max:30',
            'email'           => 'nullable|email|max:191',
            'address'         => 'nullable|string',
            'gstin'           => 'nullable|string|max:30',
            'opening_balance' => 'nullable|numeric|min:0',
            'notes'           => 'nullable|string',
        ];
    }
}
