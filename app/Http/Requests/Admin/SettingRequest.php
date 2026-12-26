<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_array($this->input('missions'))) {
            $this->merge([
                'missions' => implode("\n", array_filter($this->input('missions'), 'is_string')),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'chair_name' => ['required', 'string', 'max:255'],
            'chair_role' => ['required', 'string', 'max:255'],
            'chair_period' => ['required', 'string', 'max:100'],
            'chair_title' => ['required', 'string', 'max:255'],
            'chair_message' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'vision_note' => ['required', 'string'],
            'mission_title' => ['required', 'string', 'max:255'],
            'missions' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Kolom :attribute wajib diisi.',
        ];
    }
}
