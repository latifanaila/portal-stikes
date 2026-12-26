<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'level' => ['required', 'string', 'max:100'],
            'degree' => ['nullable', 'string', 'max:100'],
            'duration' => ['nullable', 'string', 'max:100'],
            'accreditation' => ['nullable', 'string', 'max:150'],
            'accreditation_tone' => ['nullable', 'in:primary,tertiary,secondary,success'],
            'icon' => ['nullable', 'string', 'max:50'],
            'tone' => ['nullable', 'in:primary,tertiary'],
            'description' => ['required', 'string'],
            'overview' => ['nullable', 'string'],
            'highlights' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'level.required' => 'Jenjang wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
        ];
    }
}
