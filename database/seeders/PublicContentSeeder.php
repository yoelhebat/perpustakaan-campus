<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Book;
use App\Models\BookRequest;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class PublicContentSeeder extends Seeder
{
    public function run(): void
    {
        $newsItems = [
            [
                'slug' => 'perluasan-akses-jurnal-internasional-2026',
                'title' => 'Perluasan Akses Jurnal Internasional 2026',
                'body' => 'Akses penuh ke basis data IEEE dan ScienceDirect kini aktif melalui portal SSO kampus bagi seluruh mahasiswa dan dosen.',
                'image_url' => '/images/berita-jurnal-digital.jpg',
                'published_at' => '2026-12-28 08:00:00',
            ],
            [
                'slug' => 'penambahan-420-buku-referensi-semester-genap',
                'title' => 'Penambahan 420 Buku Referensi Semester Genap',
                'body' => 'Koleksi baru mencakup teknik informatika, ekonomi pembangunan, ilmu hukum, dan metodologi riset.',
                'image_url' => '/images/berita-koleksi-buku.jpg',
                'published_at' => '2026-12-22 09:00:00',
            ],
            [
                'slug' => 'lokakarya-sitasi-ilmiah-manajemen-referensi',
                'title' => 'Lokakarya Sitasi Ilmiah & Manajemen Referensi',
                'body' => 'Pelatihan penggunaan Zotero dan Mendeley untuk mahasiswa tingkat akhir dalam penyusunan skripsi dan artikel ilmiah.',
                'image_url' => '/images/berita-lokakarya-literasi.jpg',
                'published_at' => '2026-12-15 10:00:00',
            ],
        ];

        foreach ($newsItems as $item) {
            News::query()->updateOrCreate(['slug' => $item['slug']], $item);
        }

        $announcements = [
            [
                'title' => 'Jam Operasional Libur Akhir Tahun',
                'body' => 'Layanan sirkulasi buka pukul 09.00–15.00 WIB pada 29–31 Des 2026.',
                'published_at' => '2026-12-27 08:00:00',
            ],
            [
                'title' => 'Bebas Pustaka Wisuda Periode I',
                'body' => 'Pengajuan surat bebas pustaka dibuka daring hingga 15 Januari 2027.',
                'published_at' => '2026-12-24 08:00:00',
            ],
            [
                'title' => 'Usulan Pengadaan Buku 2027',
                'body' => 'Mahasiswa dapat mengajukan usulan buku baru melalui formulir daring.',
                'published_at' => '2026-12-18 08:00:00',
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::query()->firstOrCreate(['title' => $item['title']], $item);
        }

        $programs = [
            ['name' => 'Teknik Informatika', 'description' => 'Koleksi pemrograman, algoritma, basis data, jaringan komputer, dan rekayasa perangkat lunak.'],
            ['name' => 'Ekonomi & Bisnis', 'description' => 'Referensi ekonomi makro, akuntansi, manajemen keuangan, dan kewirausahaan.'],
            ['name' => 'Ilmu Hukum', 'description' => 'Literatur hukum tata negara, perdata, pidana, serta peraturan perundang-undangan.'],
            ['name' => 'Pendidikan & Sastra', 'description' => 'Buku pedagogi, kurikulum, linguistik, dan karya sastra akademik.'],
        ];

        foreach ($programs as $item) {
            StudyProgram::query()->firstOrCreate(['name' => $item['name']], $item);
        }

        $facilities = [
            ['name' => 'Ruang Baca Tenang', 'description' => 'Area studi individu dengan pencahayaan alami dan stopkontak di setiap meja.', 'image_url' => null],
            ['name' => 'Ruang Diskusi Kelompok', 'description' => '8 ruang kedap suara berkapasitas 6–10 orang dengan layar presentasi.', 'image_url' => null],
            ['name' => 'Kiosk Katalog & Riset', 'description' => '24 unit komputer akses cepat OPAC dan repositori tugas akhir.', 'image_url' => null],
            ['name' => 'Wi-Fi Kampus Berkecepatan Tinggi', 'description' => 'Koneksi nirkabel merata di seluruh lantai gedung perpustakaan.', 'image_url' => null],
        ];

        foreach ($facilities as $item) {
            Facility::query()->firstOrCreate(['name' => $item['name']], $item);
        }

        $books = [
            [
                'isbn' => '978-602-441-218-4',
                'title' => 'Pengantar Algoritma & Struktur Data',
                'author' => 'Dr. Hendra Wijaya',
                'publisher' => 'Pustaka Akademika',
                'year' => 2024,
                'category' => 'Ilmu Komputer',
                'stock' => 6,
                'cover_url' => null,
                'description' => 'Buku ini membahas konsep fundamental perancangan algoritma, analisis kompleksitas waktu dan ruang, serta implementasi struktur data modern seperti pohon seimbang, graf, dan tabel hash. Disertai studi kasus dan latihan soal terstruktur untuk mahasiswa teknik informatika dan sistem informasi.',
            ],
            [
                'isbn' => '978-602-289-510-2',
                'title' => 'Metodologi Penelitian Kuantitatif & Kualitatif',
                'author' => 'Prof. Dr. Sugiyono',
                'publisher' => 'Alfabeta',
                'year' => 2023,
                'category' => 'Metodologi Riset',
                'stock' => 8,
                'cover_url' => null,
                'description' => 'Panduan komprehensif penyusunan proposal, perancangan instrumen, teknik pengumpulan data, dan analisis penelitian kuantitatif, kualitatif, maupun kombinasi (R&D).',
            ],
            [
                'isbn' => '978-602-881-405-7',
                'title' => 'Ekonomi Makro Indonesia Kontemporer',
                'author' => 'Dr. Sri Lestari',
                'publisher' => 'Rajawali Pers',
                'year' => 2025,
                'category' => 'Ekonomi & Bisnis',
                'stock' => 1,
                'cover_url' => null,
                'description' => 'Analisis kebijakan moneter, fiskal, inflasi, dan pertumbuhan ekonomi Indonesia dalam konteks dinamika perekonomian global.',
            ],
            [
                'isbn' => '978-602-425-772-9',
                'title' => 'Hukum Tata Negara & Konstitusi Modern',
                'author' => 'Prof. Bagus Santoso',
                'publisher' => 'Sinar Grafika',
                'year' => 2022,
                'category' => 'Ilmu Hukum',
                'stock' => 4,
                'cover_url' => null,
                'description' => 'Kajian teoritis dan praktis mengenai struktur ketatanegaraan, pembagian kekuasaan, serta perkembangan hukum konstitusi di Indonesia.',
            ],
            [
                'isbn' => '978-623-01-1234-5',
                'title' => 'Arsitektur Basis Data Relasional & SQL',
                'author' => 'Ir. Budi Raharjo',
                'publisher' => 'Informatika Bandung',
                'year' => 2024,
                'category' => 'Ilmu Komputer',
                'stock' => 0,
                'cover_url' => null,
                'description' => 'Membahas normalisasi, pemodelan relasional, indexing, transaksi ACID, serta penulisan kueri SQL portabel untuk MySQL dan PostgreSQL.',
            ],
            [
                'isbn' => '978-602-06-4455-1',
                'title' => 'Manajemen Keuangan Korporat',
                'author' => 'Dr. Ratna Dewi',
                'publisher' => 'Salemba Empat',
                'year' => 2023,
                'category' => 'Ekonomi & Bisnis',
                'stock' => 5,
                'cover_url' => null,
                'description' => 'Pembahasan nilai waktu uang, penilaian aset, struktur modal, kebijakan dividen, serta pengelolaan risiko keuangan perusahaan.',
            ],
            [
                'isbn' => '978-623-01-2345-8',
                'title' => 'Rekayasa Perangkat Lunak Berorientasi Objek',
                'author' => 'Dr. Adi Nugroho',
                'publisher' => 'Andi Offset',
                'year' => 2023,
                'category' => 'Ilmu Komputer',
                'stock' => 3,
                'cover_url' => null,
                'description' => 'Pendekatan sistematis pengembangan perangkat lunak mulai dari analisis kebutuhan, pemodelan UML, pola desain, hingga pengujian otomatis.',
            ],
            [
                'isbn' => '978-602-425-990-7',
                'title' => 'Hukum Perdata & Kontrak Bisnis',
                'author' => 'Dr. Kartika Putri, S.H., M.H.',
                'publisher' => 'Kencana Prenada',
                'year' => 2024,
                'category' => 'Ilmu Hukum',
                'stock' => 2,
                'cover_url' => null,
                'description' => 'Mengulas asas-asas hukum perjanjian, wanprestasi, penyelesaian sengketa, serta penyusunan kontrak bisnis yang berkeadilan.',
            ],
            [
                'isbn' => '978-602-289-612-3',
                'title' => 'Statistika Terapan untuk Riset Akademik',
                'author' => 'Dr. Wahyu Prasetyo',
                'publisher' => 'Erlangga',
                'year' => 2022,
                'category' => 'Metodologi Riset',
                'stock' => 7,
                'cover_url' => null,
                'description' => 'Pengantar statistika deskriptif, inferensial, uji hipotesis, regresi linear, dan interpretasi hasil analisis data penelitian.',
            ],
            [
                'isbn' => '978-623-01-3456-1',
                'title' => 'Keamanan Jaringan & Sistem Informasi',
                'author' => 'Onno W. Purbo',
                'publisher' => 'Elex Media Komputindo',
                'year' => 2025,
                'category' => 'Ilmu Komputer',
                'stock' => 4,
                'cover_url' => null,
                'description' => 'Teknik pengamanan jaringan komputer, kriptografi dasar, manajemen akses, serta praktik mitigasi kerentanan aplikasi web.',
            ],
            [
                'isbn' => '978-602-06-5566-4',
                'title' => 'Akuntansi Biaya & Pengendalian Manajemen',
                'author' => 'Dr. Fajar Hidayat',
                'publisher' => 'Salemba Empat',
                'year' => 2021,
                'category' => 'Ekonomi & Bisnis',
                'stock' => 6,
                'cover_url' => null,
                'description' => 'Konsep penentuan harga pokok produksi, penganggaran, analisis varians, dan evaluasi kinerja unit bisnis.',
            ],
            [
                'isbn' => '978-602-441-555-0',
                'title' => 'Penulisan Karya Ilmiah & Publikasi Jurnal',
                'author' => 'Prof. Dr. Nurlaela Sari',
                'publisher' => 'Deepublish',
                'year' => 2024,
                'category' => 'Metodologi Riset',
                'stock' => 9,
                'cover_url' => null,
                'description' => 'Langkah praktis merumuskan masalah penelitian, menyusun tinjauan pustaka, mengelola sitasi, dan menembus jurnal bereputasi.',
            ],
            [
                'isbn' => '978-602-441-701-1',
                'title' => 'Hukum Administrasi Negara Indonesia',
                'author' => 'Prof. Ridwan HR',
                'publisher' => 'Rajawali Pers',
                'year' => 2023,
                'category' => 'Ilmu Hukum',
                'stock' => 3,
                'cover_url' => null,
                'description' => 'Membahas kewenangan pemerintah, keputusan tata usaha negara, pelayanan publik, serta mekanisme pengawasan administrasi.',
            ],
            [
                'isbn' => '978-623-01-4567-4',
                'title' => 'Pengembangan Aplikasi Web Modern',
                'author' => 'Rizky Pratama, M.Kom.',
                'publisher' => 'Pustaka Akademika',
                'year' => 2025,
                'category' => 'Ilmu Komputer',
                'stock' => 5,
                'cover_url' => null,
                'description' => 'Membangun aplikasi web responsif, aksesibel, dan aman menggunakan arsitektur MVC, RESTful principles, dan praktik pengujian terstruktur.',
            ],
            [
                'isbn' => '978-602-881-912-0',
                'title' => 'Pemasaran Digital & Perilaku Konsumen',
                'author' => 'Dr. Maya Puspita',
                'publisher' => 'Gramedia Widiasarana',
                'year' => 2024,
                'category' => 'Ekonomi & Bisnis',
                'stock' => 2,
                'cover_url' => null,
                'description' => 'Strategi pemasaran berbasis data, analitik pelanggan, serta studi perilaku konsumen di era perdagangan elektronik.',
            ],
        ];

        foreach ($books as $book) {
            Book::query()->updateOrCreate(['isbn' => $book['isbn']], $book);
        }

        $sampleRequests = [
            [
                'email' => 'nadia.kusuma@kampus.ac.id',
                'title' => 'Designing Data-Intensive Applications',
                'requester_name' => 'Nadia Kusuma',
                'nim' => '2023104021',
                'author' => 'Martin Kleppmann',
                'reason' => 'Referensi utama untuk mata kuliah Sistem Terdistribusi dan perancangan arsitektur data.',
                'status' => BookRequest::STATUS_PENDING,
                'admin_note' => null,
            ],
            [
                'email' => 'rizky.pratama@kampus.ac.id',
                'title' => 'Ekonomi Pembangunan Berkelanjutan',
                'requester_name' => 'Rizky Pratama',
                'nim' => '2022101088',
                'author' => 'Prof. Emil Salim',
                'reason' => 'Dibutuhkan sebagai sumber tinjauan pustaka skripsi mengenai ekonomi hijau.',
                'status' => BookRequest::STATUS_APPROVED,
                'admin_note' => 'Dalam proses pengadaan semester genap.',
            ],
            [
                'email' => 'fajar.nugroho@kampus.ac.id',
                'title' => 'Panduan Praktis Fotografi Komersial',
                'requester_name' => 'Fajar Nugroho',
                'nim' => '2021102044',
                'author' => 'Arief Hidayat',
                'reason' => 'Ingin menambah bahan bacaan minat fotografi di perpustakaan.',
                'status' => BookRequest::STATUS_REJECTED,
                'admin_note' => 'Di luar cakupan kurikulum program studi saat ini.',
            ],
        ];

        foreach ($sampleRequests as $req) {
            BookRequest::query()->firstOrCreate(
                ['email' => $req['email'], 'title' => $req['title']],
                $req,
            );
        }
    }
}
