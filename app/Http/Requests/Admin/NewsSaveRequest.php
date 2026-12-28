<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NewsSaveRequest extends FormRequest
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
        $newsId = $this->route('news')?->id;

        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', Rule::unique('news', 'slug')->ignore($newsId)],
            'body' => ['required', 'string', 'max:10000'],
            'image_url' => ['nullable', 'string', 'max:500', 'regex:/^(\/|https?:\/\/).+/i'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'slug.unique' => 'Slug sudah digunakan berita lain.',
            'body.required' => 'Isi berita wajib diisi.',
            'image_url.regex' => 'URL gambar harus diawali http://, https://, atau /.',
            'published_at.date' => 'Tanggal publikasi tidak valid.',
        ];
    }
}
