<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBrandProductWarrantyCardRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'product_id' => ['required', 'integer'],
            'country_id' => ['required', 'integer'],
            'brand_id' => ['required', 'integer'],
            'email' => ['required', 'string', 'email', 'max:255'],
        ];
    }
}
