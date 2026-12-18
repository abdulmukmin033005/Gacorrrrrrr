<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class ProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan bersama untuk nama dan deskripsi program.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama barang wajib diisi.',
            'nama.string' => 'Nama barang harus berupa teks.',
            'nama.max' => 'Nama barang maksimal :max karakter.',
            'deskripsi.required' => 'Deskripsi barang wajib diisi.',
            'deskripsi.string' => 'Deskripsi barang harus berupa teks.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama' => 'nama barang',
            'deskripsi' => 'deskripsi barang',
        ];
    }
}
