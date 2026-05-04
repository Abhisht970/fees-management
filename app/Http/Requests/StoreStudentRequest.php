<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage students') ?? false;
    }

    public function rules(): array
    {
        return [
            'admission_no' => ['required', 'string', 'max:50', 'unique:students,admission_no'],
            'name' => ['required', 'string', 'max:120'],
            'father_name' => ['nullable', 'string', 'max:120'],
            'mobile_number' => ['nullable', 'string', 'max:20'],
            'class_name' => ['required', 'string', 'max:50'],
            'section' => ['nullable', 'string', 'max:10'],
            'academic_year' => ['required', 'string', 'max:9'],
            'status' => ['nullable', 'in:active,inactive'],
        ];
    }
}
