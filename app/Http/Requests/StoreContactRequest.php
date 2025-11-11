<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'contact_name' => ['required', 'string'],
            'mobile_phone' => ['nullable', 'string', 'max:255'],
            'landline_phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'facebook' => ['nullable', 'string', 'max:255'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'mtu_contact_name' => ['required', 'string', 'max:255'],
            'mtu_mobile_phone' => ['nullable', 'string', 'max:255'],
            'mtu_landline_phone' => ['nullable', 'string', 'max:255'],
            'mtu_email' => ['nullable', 'string', 'max:255'],

        ];
    }
}
