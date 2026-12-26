# PRD: Portal STIKes Banua Sehat

Penyusun: Latifa Naila (C050425008), SIKC 3B
Mata kuliah: WEB (UAS), project nomor 4

Catatan: STIKes Banua Sehat adalah institusi fiktif untuk keperluan ujian. Semua data contoh juga fiktif.

## 1. Latar Belakang
Sekolah tinggi kesehatan memerlukan portal untuk menyampaikan profil, berita, dan pengumuman, serta informasi lahan praktik klinik bagi mahasiswa tiap program studi.

## 2. Tujuan
1. Menyediakan informasi institusi yang mudah diakses publik.
2. Menampilkan lahan praktik klinik per program studi.
3. Memudahkan admin dan editor mengelola konten.

## 3. Pengguna dan Hak Akses
| Pengguna | Hak akses |
|---|---|
| Pengunjung | Melihat seluruh halaman publik tanpa login |
| Admin | Mengelola semua modul, termasuk pengguna |
| Editor | Hanya mengelola berita dan pengumuman. Akses modul lain ditolak (403) |

## 4. Fitur Publik
1. Beranda: hero, sambutan ketua, berita terbaru, pengumuman, visi-misi, program studi, fasilitas, footer.
2. Daftar dan detail berita (paginasi, slug unik).
3. Daftar dan detail pengumuman (paginasi, slug unik).
4. Daftar dan detail program studi.
5. **Modul khusus, Lahan Praktik Klinik:** daftar dengan filter program studi, paginasi, dan halaman detail.
6. Tampilan responsif pada lebar 360 px dan 1366 px.

## 5. Fitur Admin
1. Login dan logout.
2. Dashboard berisi jumlah data.
3. CRUD berita dan pengumuman (admin, editor).
4. CRUD program studi (admin).
5. CRUD fasilitas (admin).
6. CRUD lahan praktik klinik (admin).
7. Pengaturan sambutan dan visi-misi (admin).
8. Manajemen pengguna (admin).

## 6. Data
| Tabel | Kolom utama |
|---|---|
| users | name, email, password, role (admin/editor) |
| study_programs | name, slug, level, description |
| posts | title, slug, type (berita/pengumuman), content, image, published_at, user_id |
| facilities | name, description, image |
| settings | key, value |
| practice_sites | study_program_id, name, slug, type, address, city, supervisor, capacity, description, image, is_active |

Relasi: lahan praktik dan program studi bersifat banyak ke banyak.

## 7. Aturan
1. Validasi dilakukan di server.
2. Slug konten publik harus unik.
3. Gambar berformat JPG, PNG, atau WEBP, maksimal 2 MB.
4. Lahan praktik yang tidak aktif tidak tampil di halaman publik.
5. File .env, API key, dan password tidak diunggah ke GitHub.

## 8. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL dan Storage di Supabase, deploy di Vercel.

## 9. Kriteria Selesai
1. Semua halaman publik dapat dibuka tanpa login.
2. Semua CRUD berjalan sesuai hak akses.
3. Minimal 5 feature test lulus, termasuk editor ditolak (403) pada manajemen pengguna.
4. Database berjalan di PostgreSQL Supabase, gambar tersimpan di Storage, Data API nonaktif.
5. Aplikasi dapat diakses melalui URL Vercel.
