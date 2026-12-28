<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'hero_title' => 'Temukan Sumber Ilmu & Referensi Akademik Terpercaya',
            'hero_subtitle' => 'Jelajahi ribuan koleksi buku cetak, skripsi, dan jurnal ilmiah untuk mendukung riset serta perkuliahan sivitas akademika.',
            'hero_image_url' => '/images/hero-ruang-baca.jpg',
            'head_greeting_title' => 'Sambutan Kepala Perpustakaan',
            'head_greeting_body' => '“Perpustakaan Kampus berkomitmen menjadi jantung literasi dan pusat kolaborasi riset. Kami terus memperbarui koleksi fisik maupun akses digital agar setiap mahasiswa dan dosen memperoleh referensi terbaik dengan layanan yang ramah dan cepat.”',
            'head_name' => 'Dr. Rina Hartati, M.Hum.',
            'head_role' => 'Kepala UPT Perpustakaan Kampus',
            'head_photo_url' => '/images/kepala-perpustakaan.jpg',
            'vision_title' => 'Pusat Pengetahuan Akademik Unggul & Inklusif',
            'vision_body' => 'Menjadi perpustakaan perguruan tinggi rujukan nasional dalam penyediaan sumber informasi ilmiah, literasi digital, dan ruang belajar kolaboratif.',
            'mission_items' => implode("\n", [
                'Mengembangkan koleksi buku cetak dan digital yang relevan dengan kurikulum seluruh program studi.',
                'Menyelenggarakan layanan sirkulasi, referensi, dan penelusuran informasi berbasis teknologi modern.',
                'Menumbuhkan budaya riset dan literasi akademik melalui ruang baca yang nyaman serta pelatihan berkala.',
            ]),
            'footer_address' => 'Gedung Perpustakaan Pusat Lt. 1–4, Jl. Pendidikan Raya No. 12, Kampus Terpadu.',
            'footer_hours_weekday' => 'Senin – Jumat: 08.00 – 20.00 WIB',
            'footer_hours_saturday' => 'Sabtu: 09.00 – 15.00 WIB',
            'footer_email' => 'perpustakaan@kampus.ac.id',
        ];

        foreach ($defaults as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
