# PRD: Portal Perpustakaan Kampus

Penyusun: Yoel Mulia Hutahayan (C030325105) · Absen 22 · Project 22

## 1. Latar belakang dan tujuan
Informasi perpustakaan dan koleksi buku perlu dapat diakses secara online. Portal ini menampilkan profil perpustakaan dan katalog, serta menerima usulan pengadaan buku.

## 2. Pengguna dan hak akses
| Fitur | Pengunjung (tanpa login) | Admin (login) |
|---|---|---|
| Melihat halaman publik dan katalog | Ya | Ya |
| Mengirim usulan buku | Ya | Ya |
| Mengelola buku dan konten | Tidak | Ya |
| Melihat dan memproses usulan | Tidak | Ya |

Tidak ada registrasi publik. Akun admin dibuat lewat seeder, dengan password dari variabel lingkungan.

## 3. Fitur publik
- Beranda: hero, sambutan kepala perpustakaan, berita, pengumuman, visi-misi, program studi yang dilayani, fasilitas, footer.
- Katalog: daftar buku, pencarian judul/penulis, filter kategori, pagination, halaman detail.
- Form usulan buku: validasi, pesan sukses, pembatasan jumlah kiriman (throttle).

## 4. Fitur admin
- Login dan logout.
- Dashboard: jumlah buku dan jumlah usulan per status.
- CRUD buku.
- CRUD usulan buku, termasuk mengubah status (menunggu, disetujui, ditolak) dan memberi catatan.
- CRUD berita, pengumuman, program studi, fasilitas; ubah hero, sambutan, visi, dan misi.

## 5. Data
| Tabel | Kolom |
|---|---|
| users | id, name, email, password |
| books | id, title, author, publisher, year, isbn (unik, opsional), category, stock, cover_url (opsional), description |
| book_requests | id, requester_name, nim (opsional), email, title, author, reason, status (default: menunggu), admin_note |
| news | id, title, slug, body, image_url, published_at |
| announcements | id, title, body, published_at |
| study_programs | id, name, description |
| facilities | id, name, description, image_url |
| settings | id, key (unik), value |

Semua tabel memiliki created_at dan updated_at.

## 6. Kebutuhan nonfungsional
- Stack: Laravel 13, Blade, Tailwind CSS, Alpine.js. MySQL untuk lokal, PostgreSQL Supabase dan Vercel untuk online.
- Query harus berjalan di MySQL dan PostgreSQL.
- Gambar memakai URL, karena penyimpanan berkas di Vercel tidak permanen.
- Tampilan rapi pada lebar 360 px dan 1366 px.
- Keamanan: CSRF, validasi server, password di-hash, .env tidak masuk Git.

## 7. Kriteria selesai
- [ ] Semua bagian beranda tampil dari data database.
- [ ] Pencarian dan filter katalog berfungsi.
- [ ] Usulan yang valid tersimpan dan muncul di admin; yang tidak valid ditolak dengan pesan.
- [ ] Halaman admin tidak bisa dibuka tanpa login.
- [ ] CRUD buku dan usulan berfungsi.
- [ ] Tidak ada scroll horizontal pada 360 px.
- [ ] Website online dapat dibuka tanpa login.
