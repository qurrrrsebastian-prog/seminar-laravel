<?php

namespace App\Control\Request;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nim' => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/', 'unique:tb_mahasiswa,nim'],
            'nama' => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z\s\.\-]+$/'],
            'email' => ['required', 'email', 'max:100'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nim' => strip_tags(trim((string) $this->input('nim'))),
            'nama' => strip_tags(trim((string) $this->input('nama'))),
            'email' => strip_tags(trim((string) $this->input('email'))),
        ]);
    }

    public function messages(): array
    {
        return [
            'nim.regex' => 'NIM hanya boleh berisi angka.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'nama.regex' => 'Nama hanya boleh huruf, spasi, titik, dan strip.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];
    }
}
