<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreLocationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'wine_country_id' => ['required', 'integer'],
            'address' => ['required', 'string', 'max:255'],
            'coordinates' => ['nullable', 'string', 'max:255'],
        ];
    }
}
