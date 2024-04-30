<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image'],
            'image_ar' => ['image'],
            
            'home_background_image' => ['required', 'image'],
            'home_background_image_ar' => ['image'],
            
            'banner' => ['required', 'image'],
            
            'background_image' => ['required', 'image'],
            'background_image_ar' => ['image'],
            
            'banner' => ['required', 'image'],
            'banner_ar' => ['image'],
        ];
    }
}
