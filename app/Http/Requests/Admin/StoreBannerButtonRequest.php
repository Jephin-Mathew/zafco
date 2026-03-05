<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreBannerButtonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'banner_id' => ['required', 'integer'],
            'title' => ['required', 'string', 'max:255'],
            'link' => ['required', 'url', 'max:255'],
            'title_2' => ['nullable', 'string', 'max:255'],
            'link_2' => ['nullable', 'url', 'max:255'],
            'title_ar' => ['nullable', 'string', 'max:255'],
            'link_ar' => ['nullable', 'url', 'max:255'],
            'title_ar2' => ['nullable', 'string', 'max:255'],
            'link_ar2' => ['nullable', 'url', 'max:255'],
            'title_rs' => ['nullable', 'string', 'max:255'],
            'link_rs' => ['nullable', 'url', 'max:255'],
            'title_rs2' => ['nullable', 'string', 'max:255'],
            'link_rs2' => ['nullable', 'url', 'max:255'],
            'status' => ['nullable', 'boolean']
        ];
    }
}
