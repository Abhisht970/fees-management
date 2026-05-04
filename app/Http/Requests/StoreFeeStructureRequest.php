<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFeeStructureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage fee structures') ?? false;
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', 'exists:students,id'],
            'academic_year' => ['required', 'string', 'max:9'],
            'total_fees' => ['required', 'numeric', 'min:0'],
            'fees_type' => ['required', 'in:monthly,quarterly,yearly,one_time'],
            'frequency_count' => ['nullable', 'integer', 'min:1'],
            'discount_amount' => ['nullable', 'numeric', 'min:0', 'lte:total_fees'],
            'late_fee_rule' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:active,inactive'],
        ];
    }
}
