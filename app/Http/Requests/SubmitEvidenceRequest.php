<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasLocalizedMessages;
use Illuminate\Foundation\Http\FormRequest;

class SubmitEvidenceRequest extends FormRequest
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
            'payment_method_id' => ['required', 'integer', 'exists:payment_methods,id'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:100000000'],
            'evidence' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:8192'],
            'idempotency_key' => ['nullable', 'string', 'max:120', 'regex:/^[A-Za-z0-9_-]{8,120}$/'],
        ];
    }
}
