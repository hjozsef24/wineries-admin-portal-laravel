<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreStatisticsRequest extends FormRequest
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
            'all_guests' => ['nullable', 'integer'],
            'hungarian_guests' => ['nullable', 'integer'],
            'foreign_guests' => ['nullable', 'integer'],
            'guests_from_capital' => ['nullable', 'integer'],
            'overnight_guests' => ['nullable', 'integer'],
            'hungarian_overnight_guests' => ['nullable', 'integer'],
            'foreign_overnight_guests' => ['nullable', 'integer'],
            'foreign_sending_markets' => ['nullable', 'array'],
            'is_member_of_wine_route' => ['nullable', 'boolean'],
            'wine_routes' => ['nullable', 'string'],
            'other_wine_route' => ['nullable', 'string'],
            'domestic_sales' => ['nullable', 'integer'],
            'foreign_sales' => ['nullable', 'integer'],
            'export_markets' => ['nullable', 'array'],
        ];
    }
}
