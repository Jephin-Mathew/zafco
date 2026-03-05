<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreBrandProductCatalogueRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'brand_id'   => ['required', 'integer'],
            'product_id' => [
                'required',
                function ($attribute, $value, $fail) {
                    // Accept if the value is numeric or starts with "sub_"
                    if (!is_numeric($value) && !str_starts_with($value, 'sub_')) {
                        $fail("The {$attribute} must be either an integer or a valid sub-product identifier.");
                    }
                },
            ],
            'filename'   => ['required', 'file'],
        ];
    }
}
