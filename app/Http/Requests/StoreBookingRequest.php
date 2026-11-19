<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasLocalizedMessages;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    use HasLocalizedMessages;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'service_type' => ['required', 'string', 'in:package,flight,hotel,service'],
            'service_ref_id' => ['nullable', 'integer'],
            'departure_id' => ['nullable', 'integer', 'exists:departures,id'],
            'travelers_count' => ['required', 'integer', 'min:1', 'max:30'],
            'contact_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'locale' => ['required', 'string', 'in:ar,en'],
            'consent' => ['required', 'accepted'],
            'idempotency_key' => ['nullable', 'string', 'max:120', 'regex:/^[A-Za-z0-9_-]{8,120}$/'],
            'source' => ['nullable', 'string', 'max:30'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'locale' => $this->input('locale', app()->getLocale()),
            'source' => $this->input('source', 'website'),
        ]);
    }
}
