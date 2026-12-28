<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookSaveRequest extends FormRequest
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
        $bookId = $this->route('book')?->id;

        return [
            'title' => ['required', 'string', 'max:200'],
            'author' => ['required', 'string', 'max:150'],
            'publisher' => ['required', 'string', 'max:150'],
            'year' => ['required', 'integer', 'min:1900', 'max:' . (now()->year + 1)],
            'isbn' => ['nullable', 'string', 'max:40', Rule::unique('books', 'isbn')->ignore($bookId)],
            'category' => ['required', 'string', 'max:100'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'cover_url' => ['nullable', 'string', 'max:500', 'regex:/^(\/|https?:\/\/).+/i'],
            'description' => ['nullable', 'string', 'max:3000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul buku wajib diisi.',
            'author.required' => 'Nama penulis wajib diisi.',
            'publisher.required' => 'Penerbit wajib diisi.',
            'year.required' => 'Tahun terbit wajib diisi.',
            'year.integer' => 'Tahun terbit harus berupa angka.',
            'year.min' => 'Tahun terbit minimal 1900.',
            'year.max' => 'Tahun terbit tidak valid.',
            'isbn.unique' => 'ISBN sudah digunakan oleh buku lain.',
            'category.required' => 'Kategori wajib diisi.',
            'stock.required' => 'Stok wajib diisi.',
            'stock.integer' => 'Stok harus berupa angka.',
            'stock.min' => 'Stok tidak boleh negatif.',
            'cover_url.regex' => 'URL sampul harus diawali http://, https://, atau /.',
        ];
    }
}
