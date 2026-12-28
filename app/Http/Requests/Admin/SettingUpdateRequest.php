<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingUpdateRequest extends FormRequest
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
            'hero_title' => ['required', 'string', 'max:200'],
            'hero_subtitle' => ['required', 'string', 'max:500'],
            'hero_image_url' => ['nullable', 'string', 'max:500', 'regex:/^(\/|https?:\/\/).+/i'],
            'head_greeting_title' => ['required', 'string', 'max:150'],
            'head_greeting_body' => ['required', 'string', 'max:2000'],
            'head_name' => ['required', 'string', 'max:150'],
            'head_role' => ['required', 'string', 'max:150'],
            'head_photo_url' => ['nullable', 'string', 'max:500', 'regex:/^(\/|https?:\/\/).+/i'],
            'vision_title' => ['required', 'string', 'max:200'],
            'vision_body' => ['required', 'string', 'max:1000'],
            'mission_items' => ['required', 'string', 'max:3000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'hero_title.required' => 'Judul hero wajib diisi.',
            'hero_subtitle.required' => 'Subjudul hero wajib diisi.',
            'hero_image_url.regex' => 'URL gambar hero harus diawali http://, https://, atau /.',
            'head_greeting_title.required' => 'Judul sambutan wajib diisi.',
            'head_greeting_body.required' => 'Isi sambutan wajib diisi.',
            'head_name.required' => 'Nama kepala perpustakaan wajib diisi.',
            'head_role.required' => 'Jabatan kepala perpustakaan wajib diisi.',
            'head_photo_url.regex' => 'URL foto kepala perpustakaan harus diawali http://, https://, atau /.',
            'vision_title.required' => 'Judul visi wajib diisi.',
            'vision_body.required' => 'Isi visi wajib diisi.',
            'mission_items.required' => 'Daftar misi wajib diisi.',
        ];
    }
}
