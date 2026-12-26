# Prompt Backend (OpenCode)

```
Baca AGENTS.md dan docs/PRD.md. Halaman publik sudah jadi dengan data dummy. Acuan tampilan admin: design/06 sampai design/09. File tersebut besar karena berisi base64, buang dulu teks base64 ke salinan sementara di luar project sebelum dibaca.

Tugas: bangun backend lengkap.

1. Migration, model, relasi, factory, dan seeder untuk: users (tambah role admin/editor), study_programs, posts (type berita/pengumuman), facilities, settings, practice_sites.
2. Ganti semua data dummy halaman publik dengan Eloquent. Lahan praktik yang is_active = false tidak tampil (detailnya 404).
3. Login dan logout manual (tanpa paket tambahan), dengan pembatasan percobaan login.
4. Middleware role. Admin: semua modul. Editor: hanya berita dan pengumuman, modul lain 403.
5. Dashboard dan CRUD admin: berita/pengumuman, program studi, fasilitas, lahan praktik (modul khusus), pengaturan sambutan dan visi-misi, pengguna.
6. Gunakan resource controller, Form Request, paginasi, slug unik otomatis, dan konfirmasi sebelum hapus.
7. Upload gambar JPG/PNG/WEBP maksimal 2 MB melalui Storage, disk diambil dari konfigurasi agar mudah diganti ke Supabase Storage.
8. Seeder membuat admin@stikes.test dan editor@stikes.test. Password diambil dari .env (SEED_ADMIN_PASSWORD dan SEED_EDITOR_PASSWORD) lewat file config, jangan ditulis di kode. Tambahkan nama variabelnya (tanpa nilai) ke .env.example. Data contoh fiktif, minimal 3 prodi dan 8 lahan praktik.
9. Feature test minimal 5, termasuk: editor mendapat 403 pada manajemen pengguna, tamu diarahkan ke login, admin bisa menambah lahan praktik, validasi menolak data kosong, lahan nonaktif tidak tampil. Test memakai SQLite in-memory, bukan database lokal saya.

Query harus jalan di MySQL dan PostgreSQL. Tampilan admin responsif di 360 px.
Buat rencana singkat, kerjakan bertahap, lalu jalankan php artisan test sampai lulus. Jangan menjalankan migrate:fresh tanpa izin saya.
```

## Catatan perbaikan
- Masalah:
- Prompt yang saya kirim:
- Hasil:
