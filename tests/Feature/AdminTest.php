<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Book;
use App\Models\BookRequest;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Database\Seeders\PublicContentSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            SettingSeeder::class,
            PublicContentSeeder::class,
        ]);

        $this->admin = User::factory()->create([
            'name' => 'Admin Pustaka',
            'email' => 'admin@kampus.ac.id',
            'password' => 'SecretPassword123!',
        ]);
    }

    public function test_guests_cannot_access_admin_routes(): void
    {
        $routes = [
            route('admin.dashboard'),
            route('admin.books.index'),
            route('admin.book-requests.index'),
            route('admin.news.index'),
            route('admin.announcements.index'),
            route('admin.study-programs.index'),
            route('admin.facilities.index'),
            route('admin.settings.edit'),
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_admin_can_login_and_logout(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk Panel Admin');

        $this->post(route('login.store'), [
            'email' => 'admin@kampus.ac.id',
            'password' => 'salah-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post(route('login.store'), [
            'email' => 'admin@kampus.ac.id',
            'password' => 'SecretPassword123!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($this->admin);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_dashboard_displays_counts_for_books_and_requests_per_status(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Ringkasan')
            ->assertSee('15')
            ->assertSee('1 usulan')
            ->assertSee('Designing Data-Intensive Applications');
    }

    public function test_admin_can_crud_books(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.books.index'))
            ->assertOk()
            ->assertSee('Kelola Koleksi Buku');

        $this->actingAs($this->admin)
            ->post(route('admin.books.store'), [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'publisher' => 'Prentice Hall',
                'year' => 2008,
                'isbn' => '978-0-13-235088-4',
                'category' => 'Ilmu Komputer',
                'stock' => 4,
                'cover_url' => '',
                'description' => 'Panduan menulis kode yang bersih dan mudah dirawat.',
            ])
            ->assertRedirect(route('admin.books.index'));

        $book = Book::query()->where('isbn', '978-0-13-235088-4')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.books.update', $book), [
                'title' => 'Clean Code (Edisi Revisi)',
                'author' => 'Robert C. Martin',
                'publisher' => 'Prentice Hall',
                'year' => 2008,
                'isbn' => '978-0-13-235088-4',
                'category' => 'Ilmu Komputer',
                'stock' => 7,
                'cover_url' => '',
                'description' => 'Diperbarui.',
            ])
            ->assertRedirect(route('admin.books.index'));

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'Clean Code (Edisi Revisi)',
            'stock' => 7,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.books.destroy', $book))
            ->assertRedirect(route('admin.books.index'));

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_admin_can_crud_book_requests_and_update_status_with_note(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.book-requests.store'), [
                'requester_name' => 'Budi Santoso',
                'nim' => 'C030325999',
                'email' => 'budi@kampus.ac.id',
                'title' => 'Refactoring',
                'author' => 'Martin Fowler',
                'reason' => 'Sangat membantu praktikum pemeliharaan perangkat lunak.',
                'status' => BookRequest::STATUS_PENDING,
                'admin_note' => '',
            ])
            ->assertRedirect(route('admin.book-requests.index'));

        $req = BookRequest::query()->where('title', 'Refactoring')->firstOrFail();

        $this->actingAs($this->admin)
            ->patch(route('admin.book-requests.update-status', $req), [
                'status' => BookRequest::STATUS_APPROVED,
                'admin_note' => 'Disetujui untuk pengadaan triwulan ini.',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('book_requests', [
            'id' => $req->id,
            'status' => BookRequest::STATUS_APPROVED,
            'admin_note' => 'Disetujui untuk pengadaan triwulan ini.',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.book-requests.index', ['status' => 'disetujui']))
            ->assertOk()
            ->assertSee('Refactoring');

        $this->actingAs($this->admin)
            ->delete(route('admin.book-requests.destroy', $req))
            ->assertRedirect(route('admin.book-requests.index'));

        $this->assertDatabaseMissing('book_requests', ['id' => $req->id]);
    }

    public function test_admin_can_crud_news_announcements_programs_and_facilities(): void
    {
        // News
        $this->actingAs($this->admin)
            ->post(route('admin.news.store'), [
                'title' => 'Berita Uji Coba',
                'slug' => '',
                'body' => 'Isi berita uji coba portal perpustakaan.',
                'image_url' => '',
                'published_at' => '2026-12-28T10:00',
            ])
            ->assertRedirect(route('admin.news.index'));
        $news = News::query()->where('title', 'Berita Uji Coba')->firstOrFail();
        $this->actingAs($this->admin)->delete(route('admin.news.destroy', $news));
        $this->assertDatabaseMissing('news', ['id' => $news->id]);

        // Announcement
        $this->actingAs($this->admin)
            ->post(route('admin.announcements.store'), [
                'title' => 'Pengumuman Uji',
                'body' => 'Isi pengumuman uji.',
                'published_at' => '2026-12-28T10:00',
            ])
            ->assertRedirect(route('admin.announcements.index'));
        $announcement = Announcement::query()->where('title', 'Pengumuman Uji')->firstOrFail();
        $this->actingAs($this->admin)->delete(route('admin.announcements.destroy', $announcement));
        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);

        // Study Program
        $this->actingAs($this->admin)
            ->post(route('admin.study-programs.store'), [
                'name' => 'Sistem Informasi',
                'description' => 'Program studi sistem informasi.',
            ])
            ->assertRedirect(route('admin.study-programs.index'));
        $program = StudyProgram::query()->where('name', 'Sistem Informasi')->firstOrFail();
        $this->actingAs($this->admin)->delete(route('admin.study-programs.destroy', $program));
        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);

        // Facility
        $this->actingAs($this->admin)
            ->post(route('admin.facilities.store'), [
                'name' => 'Pojok Baca Santai',
                'description' => 'Sofa nyaman di lantai 2.',
                'image_url' => '',
            ])
            ->assertRedirect(route('admin.facilities.index'));
        $facility = Facility::query()->where('name', 'Pojok Baca Santai')->firstOrFail();
        $this->actingAs($this->admin)->delete(route('admin.facilities.destroy', $facility));
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }

    public function test_admin_can_update_home_settings_and_reflect_on_public_home(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.settings.update'), [
                'hero_title' => 'Judul Hero Baru Dari Admin',
                'hero_subtitle' => 'Subjudul hero terbaru.',
                'hero_image_url' => '/images/hero-ruang-baca.jpg',
                'head_greeting_title' => 'Sambutan Kepala Terbaru',
                'head_greeting_body' => 'Selamat datang di perpustakaan kami.',
                'head_name' => 'Dr. Rina Hartati, M.Hum.',
                'head_role' => 'Kepala Perpustakaan',
                'head_photo_url' => '/images/kepala-perpustakaan.jpg',
                'vision_title' => 'Visi Baru Kampus',
                'vision_body' => 'Menjadi perpustakaan digital unggulan.',
                'mission_items' => "Misi pertama.\nMisi kedua.",
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHas('success');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Judul Hero Baru Dari Admin')
            ->assertSee('Sambutan Kepala Terbaru')
            ->assertSee('Visi Baru Kampus')
            ->assertSee('Misi kedua.');
    }
}
