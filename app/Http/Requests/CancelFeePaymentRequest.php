<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CancelFeePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('cancel payments') ?? false;
    }

    public function rules(): array
    {
        return [
            'cancel_reason' => ['required', 'string', 'min:3', 'max:500'],
        ];
    }
}
