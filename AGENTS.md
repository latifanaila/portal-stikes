# AGENTS.md: Portal STIKes Banua Sehat

Baca docs/PRD.md sebelum mengerjakan apa pun.

## Teknologi
- Laravel 13, PHP 8.3 ke atas
- Blade, Tailwind CSS, Alpine.js
- MySQL (lokal), PostgreSQL Supabase (online), Vercel

## Aturan kode
- Ikuti konvensi Laravel: resource controller, Form Request, Eloquent, migration.
- Validasi selalu di server.
- Konten publik memakai slug unik dan paginasi.
- Gambar diakses lewat Storage facade dengan disk dari konfigurasi.
- Query harus berjalan di MySQL dan PostgreSQL.
- Gunakan komponen dan layout Blade, hindari kode berulang.
- Teks antarmuka berbahasa Indonesia.

## Hak akses
- admin: semua modul.
- editor: hanya berita dan pengumuman. Modul lain ditolak dengan 403.

## Desain
- Ikuti hasil ekspor di folder design/.
- Rapi pada lebar 360 px dan 1366 px.

## Larangan
- Jangan commit .env, API key, atau password.
- Jangan menambah paket tanpa persetujuan.
- Jangan menambah fitur di luar PRD.

## Cara kerja
- Kerjakan bertahap dan jelaskan file yang diubah.
- Jalankan php artisan test setelah mengubah backend.
