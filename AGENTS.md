# AGENTS.md

## Proyek
Portal Perpustakaan Kampus. Acuan utama: docs/PRD.md. Acuan tampilan: folder design/.

## Stack
Laravel 13 (PHP 8.3+), Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL Supabase dan Vercel (online). Jangan menambah framework frontend lain.

## Aturan kode
- Ikuti konvensi Laravel: migration, model, resource controller, Form Request.
- Gunakan layout dan komponen Blade; hindari markup berulang.
- Gunakan Eloquent atau query builder, tanpa SQL khusus MySQL.
- Label dan pesan antarmuka berbahasa Indonesia; nama kode berbahasa Inggris.
- Mobile-first; periksa pada 360 px dan 1366 px.
- Semua route admin memakai middleware auth.

## Keamanan
- Jangan commit .env, API key, atau password.
- Jangan menjalankan migrate:fresh pada database online.

## Cara kerja
- Kerjakan satu fitur per langkah, lalu jelaskan berkas yang diubah dan alasannya.
- Jangan menambah fitur di luar PRD tanpa bertanya.
- Setelah perubahan, jalankan php artisan test atau jelaskan cara mengujinya.
