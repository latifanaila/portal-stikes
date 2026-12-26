<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PracticeSiteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->filled('study_program_ids') && $this->filled('study_program_id')) {
            $this->merge([
                'study_program_ids' => [$this->input('study_program_id')],
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'type' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:150'],
            'supervisor' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:10000'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
            'study_program_ids' => ['required', 'array', 'min:1'],
            'study_program_ids.*' => ['required', 'integer', 'exists:study_programs,id'],
            'study_program_id' => ['nullable', 'integer', 'exists:study_programs,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lahan praktik wajib diisi.',
            'type.required' => 'Jenis fasilitas wajib diisi.',
            'address.required' => 'Alamat wajib diisi.',
            'city.required' => 'Kota wajib diisi.',
            'supervisor.required' => 'Pembimbing klinik wajib diisi.',
            'capacity.required' => 'Kapasitas wajib diisi.',
            'capacity.integer' => 'Kapasitas harus berupa angka.',
            'capacity.min' => 'Kapasitas minimal 1 mahasiswa.',
            'description.required' => 'Deskripsi wajib diisi.',
            'study_program_ids.required' => 'Pilih minimal satu program studi terkait.',
            'study_program_ids.min' => 'Pilih minimal satu program studi terkait.',
            'image.image' => 'Berkas gambar tidak valid.',
            'image.mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
