<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreServicesRequest extends FormRequest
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
            'guided_wine_tasting' => ['nullable', 'array'],
            'meal' => ['nullable', 'array'],
            'cellar_tour' => ['nullable', 'array'],
            'vineyard_tour' => ['nullable', 'array'],
            'own_accomodation' => ['nullable', 'array'],
            'event_venue' => ['nullable', 'array'],
            'bank_card_payment' => ['nullable', 'array'],
            'szep_card_payment' => ['nullable', 'array'],
            'wifi' => ['nullable', 'array'],
            'own_parking' => ['nullable', 'array'],
            'barrier_free' => ['nullable', 'array'],
        ];
    }

    protected function prepareForValidation()
    {
        $data = $this->all();

        $services = [
            'guided_wine_tasting',
            'meal',
            'cellar_tour',
            'vineyard_tour',
            'own_accomodation',
            'event_venue',
            'bank_card_payment',
            'szep_card_payment',
            'wifi',
            'own_parking',
            'barrier_free',
        ];

        foreach ($services as $service) {
            if (! isset($data[$service])) {
                $data[$service] = null;
            }
        }

        $data = $this->normalizeIsActive($data);

        $this->merge($data);
    }

    protected function normalizeIsActive(array $array): array
    {
        foreach ($array as $key => &$value) {
            if (is_array($value)) {
                if ($key === 'is_active') {
                    $value = 1;
                } else {
                    $value = $this->normalizeIsActive($value);
                }
            }
        }

        return $array;
    }
}
