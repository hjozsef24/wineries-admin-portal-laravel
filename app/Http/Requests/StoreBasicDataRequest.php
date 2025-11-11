<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreBasicDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'company' => ['required', 'string', 'max:255'],
            'oenologist' => ['nullable', 'string', 'max:255'],
            'winery_hu' => ['nullable', 'string', 'max:255'],
            'winery_en' => ['nullable', 'string', 'max:255'],
            'established' => ['required', 'integer', 'min:1000', 'max:' . date('Y')],
            'annual_products' => ['nullable', 'integer', 'min:0'],
            'plantations_size' => ['nullable', 'numeric', 'min:0'],
            'cultivation_certificate' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'introduction_hu' => ['nullable', 'string'],
            'introduction_en' => ['nullable', 'string'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'thumbnail' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'gallery' => ['nullable', 'array', 'max:5'],
            'gallery.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'selected_wines' => ['nullable', 'array'],
            'selected_wines.*' => ['nullable', 'string'],
            'cultivation_methods' => ['nullable', 'array'],
            'cultivation_methods.*' => ['nullable', 'string'],
        ];
    }
}
