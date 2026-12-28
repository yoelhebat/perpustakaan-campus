<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>|string>
     */
    public function rules(): array
    {
        return [
            'requester_name' => ['required', 'string', 'max:120'],
            'nim' => ['nullable', 'string', 'max:30', 'regex:/^[0-9A-Za-z.\-]+$/'],
            'email' => ['required', 'email', 'max:150'],
            'title' => ['required', 'string', 'max:200'],
            'author' => ['required', 'string', 'max:150'],
            'reason' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'requester_name.required' => 'Nama lengkap wajib diisi.',
            'requester_name.max' => 'Nama lengkap maksimal 120 karakter.',
            'nim.max' => 'NIM maksimal 30 karakter.',
            'nim.regex' => 'Format NIM tidak valid.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 150 karakter.',
            'title.required' => 'Judul buku wajib diisi.',
            'title.max' => 'Judul buku maksimal 200 karakter.',
            'author.required' => 'Nama penulis wajib diisi.',
            'author.max' => 'Nama penulis maksimal 150 karakter.',
            'reason.required' => 'Alasan pengusulan wajib diisi.',
            'reason.min' => 'Alasan pengusulan minimal 10 karakter.',
            'reason.max' => 'Alasan pengusulan maksimal 1.000 karakter.',
        ];
    }
}
