<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBrandProductCatalogueRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    // public function rules(): array
    // {
    //     return [
    //         'product_id' => ['required', 'integer'],
    //         'brand_id' => ['required', 'integer'],
    //         'name' => ['required', 'string', 'max:255'],
    //         'email' => ['required', 'string', 'email', 'max:255'],
    //     ];
    // }

//     public function rules()
// {
//     return [
//         'product_id' => 'required|exists:product,id',
//         'brand_id' => 'required|exists:brands,id',
//         'name' => 'required|string|max:255',
//         'email' => 'required|email|max:255',
//     ];
// }

public function rules()
{
    return [
        'product_id' => [
            'required',
            function ($attribute, $value, $fail) {
                if (strpos($value, 'sub_') === 0) {
                    list($prefix, $sub_id, $field_num) = explode('_', $value);
                    // Validate if the sub-product exists
                    if (!\App\Models\ProductSubProduct::find($sub_id)) {
                        $fail('The selected sub-product is invalid.');
                    }
                } else {
                    // Validate main product existence
                    if (!\App\Models\Product::find($value)) {
                        $fail('The selected product id is invalid.');
                    }
                }
            },
        ],
        'brand_id' => 'required|exists:brands,id',
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
    ];
}

}
