<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama program wajib diisi.',
            'nama.string' => 'Nama program harus berupa teks.',
            'nama.max' => 'Nama program maksimal :max karakter.',
            'deskripsi.required' => 'Deskripsi program wajib diisi.',
            'deskripsi.string' => 'Deskripsi program harus berupa teks.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'nama program',
            'deskripsi' => 'deskripsi program',
        ];
    }
}
