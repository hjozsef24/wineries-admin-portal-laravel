<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreOpeningHoursRequest extends FormRequest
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
            'temporarily_closed' => ['nullable', 'boolean'],
            'occasional_only' => ['nullable', 'boolean'],
            'languages' => ['nullable', 'array'],
            'languages.*' => ['nullable', 'string'],
            'other_language' => ['nullable', 'string'],
            'is_seasonal' => ['nullable', 'boolean'],
            'main_season' => ['nullable'],
            'opening_hours_season' => ['nullable', 'array'],
            'out_of_season' => ['nullable'],
            'opening_hours_out_of_season' => ['nullable', 'array'],
            'is_registration_advanced' => ['nullable', 'boolean'],
            'comment_hu' => ['nullable', 'string'],
            'comment_en' => ['nullable', 'string'],
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'temporarily_closed' => $this->has('temporarily_closed'),
            'occasional_only' => $this->has('occasional_only'),
        ]);

        if (!$this->input('languages') || !in_array('other', $this->input('languages'))) {
            $this->merge([
                'other_language' => null,
            ]);
        }
    }
}
