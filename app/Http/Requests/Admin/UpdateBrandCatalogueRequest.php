<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBrandProductCatalogueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Adjust as needed.
    }

    public function rules(): array
    {
        return [
            'brand_id'        => ['required', 'integer'],
            'product_id'      => ['required', 'integer'],  // Parent product ID
            'sub_product_id'  => ['nullable', 'integer'],  // Optional sub-product ID
            'filename'        => ['nullable', 'file'],
        ];
    }
}
