<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasLocalizedMessages;
use Illuminate\Foundation\Http\FormRequest;

class IssueQuoteRequest extends FormRequest
{
    use HasLocalizedMessages;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'booking_id' => ['required', 'integer', 'exists:bookings,id'],
            'currency_code' => ['required', 'string', 'size:3', 'exists:currencies,code'],
            'departure_id' => ['nullable', 'integer', 'exists:departures,id'],
            'travelers' => ['nullable', 'integer', 'min:1', 'max:30'],
            'items' => ['nullable', 'array', 'max:30'],
            'items.*.description' => ['required_with:items', 'string', 'max:400'],
            'items.*.qty' => ['required_with:items', 'integer', 'min:1', 'max:100'],
            'items.*.unit_price' => ['required_with:items', 'numeric', 'min:0'],
            'items.*.tax' => ['nullable', 'numeric', 'min:0'],
            'items.*.discount' => ['nullable', 'numeric', 'min:0'],
            'fees' => ['nullable', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'deposit' => ['nullable', 'numeric', 'min:0'],
            'fx_rate' => ['nullable', 'numeric', 'min:0'],
            'fx_source' => ['nullable', 'string', 'max:80'],
            'valid_hours' => ['nullable', 'integer', 'min:1', 'max:720'],
            'terms' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
