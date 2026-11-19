<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasLocalizedMessages;
use Illuminate\Foundation\Http\FormRequest;

class StoreSearchRequest extends FormRequest
{
    use HasLocalizedMessages;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return $this->is('*/hotels*')
            ? [
                'destination_id' => ['nullable', 'integer', 'exists:destinations,id'],
                'destination_text' => ['required_without:destination_id', 'string', 'max:150'],
                'check_in' => ['required', 'date', 'after_or_equal:today'],
                'check_out' => ['required', 'date', 'after:check_in'],
                'rooms' => ['required', 'integer', 'min:1', 'max:10'],
                'adults' => ['required', 'integer', 'min:1', 'max:20'],
                'children' => ['nullable', 'integer', 'min:0', 'max:20'],
            ]
            : [
                'trip_type' => ['required', 'in:one_way,return,multi_city'],
                'origin' => ['required', 'string', 'size:3', 'different:destination'],
                'destination' => ['required', 'string', 'size:3', 'different:origin'],
                'departure_date' => ['required', 'date', 'after_or_equal:today'],
                'return_date' => ['required_if:trip_type,return', 'nullable', 'date', 'after_or_equal:departure_date'],
                'adults' => ['required', 'integer', 'min:1', 'max:9'],
                'children' => ['nullable', 'integer', 'min:0', 'max:9'],
                'infants' => ['nullable', 'integer', 'min:0', 'max:9'],
                'cabin' => ['required', 'in:economy,premium_economy,business,first'],
            ];
    }
}
