<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactUsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'country' => ['required', 'string', 'max:250'],
            'city' => ['required', 'string', 'max:250'],
             'request_type' => ['required', 'string', 'max:100'],
            'first_name' => ['required', 'string', 'max:250'],
             'last_name' => [ 'string', 'max:250'],
          //   'telephone_code' => [ 'string', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:250'],
            'phone_number' => ['required', 'string'],
             'message' => ['required', 'string', 'max:5000'],  
        ];
    }
}
