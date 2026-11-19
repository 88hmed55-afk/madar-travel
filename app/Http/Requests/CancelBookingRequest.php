<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasLocalizedMessages;
use Illuminate\Foundation\Http\FormRequest;

class CancelBookingRequest extends FormRequest
{
    use HasLocalizedMessages;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['reason' => ['required', 'string', 'max:1000']];
    }
}
