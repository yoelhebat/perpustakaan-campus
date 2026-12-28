<?php

namespace App\Http\Requests\Admin;

use App\Models\BookRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequestSaveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>|string>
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
            'status' => ['required', 'string', Rule::in(BookRequest::STATUSES)],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'requester_name.required' => 'Nama pengusul wajib diisi.',
            'nim.regex' => 'Format NIM tidak valid.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'title.required' => 'Judul buku wajib diisi.',
            'author.required' => 'Nama penulis wajib diisi.',
            'reason.required' => 'Alasan pengusulan wajib diisi.',
            'reason.min' => 'Alasan pengusulan minimal 10 karakter.',
            'status.required' => 'Status usulan wajib dipilih.',
            'status.in' => 'Status usulan tidak valid.',
        ];
    }
}
