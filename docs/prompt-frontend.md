# Prompt Frontend (OpenCode)

```
Baca AGENTS.md, docs/PRD.md, dan design/DESIGN.md.

Acuan tampilan ada di design/*.html. PERHATIAN: file tersebut sangat besar karena berisi gambar base64. Jangan membaca utuh. Buang dulu teks "data:image/...;base64,..." dengan skrip ke salinan sementara di luar project, lalu baca salinannya.

Tugas: bangun HALAMAN PUBLIK saja dengan Blade, Tailwind CSS, dan Alpine.js (pemasangan paket alpinejs disetujui).

Halaman:
1. Beranda: navbar, hero, sambutan ketua, berita terbaru, pengumuman, visi-misi, program studi, fasilitas, footer.
2. Daftar dan detail berita.
3. Daftar dan detail pengumuman.
4. Daftar dan detail program studi.
5. Daftar lahan praktik klinik dengan filter program studi, dan halaman detailnya.

Ketentuan:
- Satu layout Blade dan komponen yang dapat dipakai ulang.
- Data masih contoh (dummy) yang disiapkan di controller, mudah diganti dengan Eloquent nanti. Belum membuat migration, login, atau admin.
- Semua data fiktif, nama institusi STIKes Banua Sehat.
- Jangan memakai gambar yang memuat tulisan atau nama institusi lain. Gunakan placeholder SVG tanpa teks.
- Navbar mobile berupa menu hamburger dengan Alpine.js.
- Rapi pada lebar 360 px dan 1366 px, tanpa geser ke samping.
- Teks berbahasa Indonesia.

Buat rencana singkat dulu, lalu kerjakan. Setelah selesai, jalankan npm run build dan sebutkan file yang dibuat.
```

## Catatan perbaikan

- Masalah: Error "Unable to locate a class or view for component [layouts.public]": layout dipanggil sebagai komponen padahal berkasnya di folder layouts
  - Prompt perbaikan: Ubah layout dan view menjadi pola @extends/@section.
  - Hasil: Semua view memakai @extends dan @section, test lulus.
- Masalah: Test paginasi berita salah mengharapkan item halaman 1 muncul di halaman 2
  - Prompt perbaikan: Sesuaikan assertion dengan isi halaman 2.
  - Hasil: Assertion diganti ke judul item halaman 2 dan ringkasan "Menampilkan 7-8 dari 8 berita".
- Masalah: Badge "Sambutan Ketua" versi desktop tetap tampil tersembunyi di mobile
  - Prompt perbaikan: Bungkus x-badge dengan div ber-class hidden lg:block.
  - Hasil: Badge hanya tampil di desktop, mobile memakai kartu avatar ringkas.
- Masalah: Class tinggi gambar dari pemanggil x-placeholder tidak diterapkan
  - Prompt perbaikan: Tambahkan prop class pada x-placeholder dan merge dengan class default.
  - Hasil: Ilustrasi mengikuti tinggi yang diminta di tiap halaman.
- Masalah: Ada loop @foreach tanpa efek di detail lahan praktik
  - Prompt perbaikan: Hapus loop yang tidak terpakai.
  - Hasil: Bagian aksi detail lebih rapi.
- Masalah: di ponsel, beberapa kartu bertumpuk dengan bagian di bawahnya
  - Perbaikan: class h-full pada kartu dihapus, lalu di-push ulang
  - Hasil: tampilan mobile rapi.
