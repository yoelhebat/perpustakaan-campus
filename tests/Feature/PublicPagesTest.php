<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookRequest;
use Database\Seeders\PublicContentSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            SettingSeeder::class,
            PublicContentSeeder::class,
        ]);
    }

    public function test_home_page_displays_all_sections_from_database(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Temukan Sumber Ilmu &amp; Referensi Akademik Terpercaya', false)
            ->assertSee('Sambutan Kepala Perpustakaan')
            ->assertSee('Dr. Rina Hartati, M.Hum.')
            ->assertSee('Perluasan Akses Jurnal Internasional 2026')
            ->assertSee('Jam Operasional Libur Akhir Tahun')
            ->assertSee('Pusat Pengetahuan Akademik Unggul &amp; Inklusif', false)
            ->assertSee('Mengembangkan koleksi buku cetak dan digital')
            ->assertSee('Teknik Informatika')
            ->assertSee('Ruang Baca Tenang')
            ->assertSee('perpustakaan@kampus.ac.id');
    }

    public function test_catalog_displays_books_with_pagination(): void
    {
        $this->get(route('books.index'))
            ->assertOk()
            ->assertSee('Katalog Koleksi Buku')
            ->assertSee('Menampilkan 1–9 dari 15 buku');

        $this->get(route('books.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Menampilkan 10–15 dari 15 buku');
    }

    public function test_catalog_search_is_case_insensitive_for_title_author_and_isbn(): void
    {
        $this->get(route('books.index', ['q' => 'ALGORITMA']))
            ->assertOk()
            ->assertSee('Pengantar Algoritma &amp; Struktur Data', false)
            ->assertDontSee('Manajemen Keuangan Korporat');

        $this->get(route('books.index', ['q' => 'sugiyono']))
            ->assertOk()
            ->assertSee('Metodologi Penelitian Kuantitatif &amp; Kualitatif', false)
            ->assertDontSee('Pengantar Algoritma &amp; Struktur Data', false);

        $this->get(route('books.index', ['q' => '978-623-01-1234-5']))
            ->assertOk()
            ->assertSee('Arsitektur Basis Data Relasional &amp; SQL', false);
    }

    public function test_catalog_category_filter_and_empty_state(): void
    {
        $this->get(route('books.index', ['kategori' => 'Ilmu Hukum']))
            ->assertOk()
            ->assertSee('Hukum Tata Negara &amp; Konstitusi Modern', false)
            ->assertDontSee('Pengantar Algoritma &amp; Struktur Data', false);

        $this->get(route('books.index', ['q' => 'judul-tidak-ada-xyz']))
            ->assertOk()
            ->assertSee('Buku tidak ditemukan')
            ->assertSee('Tampilkan Semua Buku')
            ->assertSee('Usulkan Buku Baru');
    }

    public function test_book_detail_page_displays_book_metadata(): void
    {
        $book = Book::query()->where('isbn', '978-602-441-218-4')->firstOrFail();

        $this->get(route('books.show', $book))
            ->assertOk()
            ->assertSee($book->title)
            ->assertSee($book->author)
            ->assertSee($book->publisher)
            ->assertSee((string) $book->year)
            ->assertSee($book->isbn)
            ->assertSee('Tersedia • Stok: 6 Eksemplar');

        $this->get('/katalog/999999')->assertNotFound();
    }

    public function test_book_request_form_saves_valid_submission_with_and_without_nim(): void
    {
        $this->get(route('book-requests.create'))
            ->assertOk()
            ->assertSee('Form Usulan Pengadaan Buku');

        $this->post(route('book-requests.store'), [
            'requester_name' => 'Nadia Kusuma',
            'nim' => 'C030325105',
            'email' => 'nadia@kampus.ac.id',
            'title' => 'Designing Data-Intensive Applications',
            'author' => 'Martin Kleppmann',
            'reason' => 'Dibutuhkan untuk mata kuliah Sistem Terdistribusi.',
        ])
            ->assertRedirect(route('book-requests.create'))
            ->assertSessionHas('success');

        $this->post(route('book-requests.store'), [
            'requester_name' => 'Dosen Tamu',
            'nim' => '',
            'email' => 'dosen@kampus.ac.id',
            'title' => 'Clean Architecture',
            'author' => 'Robert C. Martin',
            'reason' => 'Referensi utama mata kuliah Rekayasa Perangkat Lunak.',
        ])
            ->assertRedirect(route('book-requests.create'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('book_requests', [
            'email' => 'nadia@kampus.ac.id',
            'nim' => 'C030325105',
            'status' => BookRequest::STATUS_PENDING,
        ]);

        $this->assertDatabaseHas('book_requests', [
            'email' => 'dosen@kampus.ac.id',
            'nim' => null,
            'status' => BookRequest::STATUS_PENDING,
        ]);
    }

    public function test_book_request_validation_rejects_invalid_data(): void
    {
        $existingCount = BookRequest::query()->count();

        $this->from(route('book-requests.create'))
            ->post(route('book-requests.store'), [
                'requester_name' => '',
                'email' => 'bukan-email',
                'title' => '',
                'author' => '',
                'reason' => 'pendek',
            ])
            ->assertRedirect(route('book-requests.create'))
            ->assertSessionHasErrors([
                'requester_name',
                'email',
                'title',
                'author',
                'reason',
            ]);

        $this->assertDatabaseCount('book_requests', $existingCount);
        $this->assertDatabaseMissing('book_requests', ['email' => 'bukan-email']);
    }

    public function test_book_request_endpoint_is_throttled(): void
    {
        $payload = [
            'requester_name' => 'Mahasiswa Uji',
            'nim' => '2026001',
            'email' => 'uji@kampus.ac.id',
            'title' => 'Judul Buku Uji',
            'author' => 'Penulis Uji',
            'reason' => 'Alasan pengujian pembatasan laju permintaan.',
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('book-requests.store'), $payload)
                ->assertRedirect(route('book-requests.create'));
        }

        $this->post(route('book-requests.store'), $payload)
            ->assertStatus(429);
    }
}
