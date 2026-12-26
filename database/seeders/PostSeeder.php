<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@stikes.test')->first()
            ?? User::query()->where('role', 'admin')->first();
        $editor = User::query()->where('email', 'editor@stikes.test')->first()
            ?? User::query()->where('role', 'editor')->first();

        if (! $admin || ! $editor) {
            throw new \RuntimeException('Jalankan UserSeeder terlebih dahulu sebelum PostSeeder.');
        }

        $posts = [
            [
                'slug' => 'mahasiswa-s1-keperawatan-raih-kelulusan-uji-kompetensi-98-persen',
                'type' => Post::TYPE_BERITA,
                'category' => 'Akademik',
                'title' => 'Mahasiswa S1 Keperawatan Raih Tingkat Kelulusan Uji Kompetensi 98%',
                'content' => "BANJARBARU - Program Studi S1 Keperawatan STIKes Banua Sehat kembali mencatatkan prestasi akademik membanggakan dengan tingkat kelulusan Uji Kompetensi sebesar 98% pada gelombang Desember 2026.\n\nCapaian ini merupakan buah dari penguatan simulasi Objective Structured Clinical Examination (OSCE) di Laboratorium Mini Hospital kampus serta pendampingan intensif dari para pembimbing klinik di lahan praktik mitra.\n\nKetua Program Studi S1 Keperawatan menyampaikan bahwa seluruh lulusan kini siap mengikuti proses penempatan tenaga kesehatan di berbagai fasilitas pelayanan kesehatan di Kalimantan Selatan.",
                'published_at' => '2026-12-22',
                'author' => 'Humas STIKes Banua Sehat',
            ],
            [
                'slug' => 'inovasi-formulasi-herbal-lahan-basah-prodi-d3-farmasi',
                'type' => Post::TYPE_BERITA,
                'category' => 'Penelitian',
                'title' => 'Inovasi Formulasi Herbal Lahan Basah oleh Prodi D3 Farmasi',
                'content' => "Tim riset mahasiswa D3 Farmasi STIKes Banua Sehat mempresentasikan hasil penelitian formulasi sediaan salep berbahan ekstrak tanaman lokal lahan basah pada forum ilmiah regional di Banjarbaru.\n\nPenelitian ini berfokus pada uji stabilitas sediaan, standarisasi ekstrak, serta potensi aktivitas antibakteri yang bermanfaat untuk pengembangan produk kesehatan berbasis kearifan lokal.\n\nDosen pembimbing berharap hasil riset ini dapat dilanjutkan ke tahap uji praklinis melalui kerja sama dengan laboratorium mitra dan industri farmasi daerah.",
                'published_at' => '2026-12-18',
                'author' => 'Humas STIKes Banua Sehat',
            ],
            [
                'slug' => 'penandatanganan-mou-lahan-praktik-dengan-rumah-sakit-mitra',
                'type' => Post::TYPE_BERITA,
                'category' => 'Kemitraan',
                'title' => 'Penandatanganan MoU Lahan Praktik dengan 4 Rumah Sakit Mitra',
                'content' => "STIKes Banua Sehat menandatangani nota kesepahaman dengan empat rumah sakit mitra untuk memperluas ketersediaan lahan praktik klinik bagi mahasiswa.\n\nKerja sama ini mencakup penambahan kuota stase klinik, penyediaan pembimbing klinik bersertifikat, serta pengembangan program pelatihan bersama bagi dosen dan tenaga kesehatan.\n\nSeluruh lahan praktik yang aktif dapat dilihat mahasiswa melalui direktori Lahan Praktik Klinik pada portal ini, lengkap dengan informasi kapasitas dan program studi yang dilayani.",
                'published_at' => '2026-12-14',
                'author' => 'Humas STIKes Banua Sehat',
            ],
            [
                'slug' => 'pemeriksaan-kesehatan-gratis-edukasi-stunting-martapura',
                'type' => Post::TYPE_BERITA,
                'category' => 'Pengabdian',
                'title' => 'Pemeriksaan Kesehatan Gratis & Edukasi Stunting di Martapura',
                'content' => "Dosen dan mahasiswa D3 Kebidanan STIKes Banua Sehat menggelar pemeriksaan kesehatan gratis serta edukasi pencegahan stunting bagi warga di kawasan Martapura, Kabupaten Banjar.\n\nKegiatan meliputi penimbangan balita, konseling gizi, pemeriksaan tekanan darah, serta penyuluhan kesehatan ibu dan anak yang dilakukan bersama tenaga kesehatan puskesmas setempat.\n\nProgram pengabdian masyarakat ini menjadi bagian dari pembelajaran berbasis komunitas yang menekankan pentingnya pelayanan promotif dan preventif bagi calon tenaga kesehatan.",
                'published_at' => '2026-12-09',
                'author' => 'Humas STIKes Banua Sehat',
            ],
            [
                'slug' => 'lokakarya-pemutakhiran-kurikulum-rekam-medis-elektronik',
                'type' => Post::TYPE_BERITA,
                'category' => 'Akademik',
                'title' => 'Lokakarya Pemutakhiran Kurikulum Berbasis Rekam Medis Elektronik',
                'content' => "STIKes Banua Sehat menyelenggarakan lokakarya pemutakhiran kurikulum yang mengintegrasikan literatur rekam medis elektronik ke dalam pembelajaran setiap program studi.\n\nKegiatan ini diikuti oleh dosen, perwakilan lahan praktik, dan alumni yang memberikan masukan mengenai kompetensi digital yang dibutuhkan tenaga kesehatan di fasilitas layanan modern.\n\nHasil lokakarya akan dituangkan dalam pembaruan rencana pembelajaran semester dan modul praktik laboratorium pada tahun akademik berikutnya.",
                'published_at' => '2026-12-04',
                'author' => 'Humas STIKes Banua Sehat',
            ],
            [
                'slug' => 'sertifikasi-bantuan-hidup-dasar-angkatan-xiv',
                'type' => Post::TYPE_BERITA,
                'category' => 'Pelatihan',
                'title' => 'Sertifikasi Bantuan Hidup Dasar (BHD) Angkatan XIV',
                'content' => "Sebanyak 140 mahasiswa STIKes Banua Sehat mengikuti pelatihan dan sertifikasi Bantuan Hidup Dasar (BHD) Angkatan XIV yang dilaksanakan di Laboratorium Mini Hospital.\n\nMateri pelatihan mencakup pengenalan tanda henti jantung, kompresi dada berkualitas tinggi, pemberian napas buatan, serta penggunaan Automated External Defibrillator (AED) pada simulasi kasus.\n\nSeluruh peserta dinyatakan lulus setelah menjalani evaluasi praktik dan menerima sertifikat yang menjadi bekal kesiapan sebelum mengikuti stase klinik.",
                'published_at' => '2026-11-28',
                'author' => 'Humas STIKes Banua Sehat',
            ],
            [
                'slug' => 'kuliah-praktik-lapangan-d3-kebidanan-puskesmas-mitra',
                'type' => Post::TYPE_BERITA,
                'category' => 'Akademik',
                'title' => 'Kuliah Praktik Lapangan Mahasiswa D3 Kebidanan di Puskesmas Mitra',
                'content' => "Mahasiswa D3 Kebidanan menjalani kuliah praktik lapangan di sejumlah puskesmas mitra untuk mendalami pelayanan kesehatan ibu, anak, dan keluarga berencana.\n\nDi bawah bimbingan bidan pembimbing, mahasiswa terlibat dalam pendampingan ibu hamil, pemeriksaan tumbuh kembang anak, serta pencatatan laporan asuhan kebidanan.\n\nKegiatan ini diharapkan memperkuat kompetensi komunikasi terapeutik dan pengambilan keputusan klinis sederhana di fasilitas pelayanan primer.",
                'published_at' => '2026-11-20',
                'author' => 'Humas STIKes Banua Sehat',
            ],
            [
                'slug' => 'seminar-hasil-riset-keperawatan-komunitas-mahasiswa',
                'type' => Post::TYPE_BERITA,
                'category' => 'Penelitian',
                'title' => 'Seminar Hasil Riset Keperawatan Komunitas Mahasiswa Semester Akhir',
                'content' => "Program Studi S1 Keperawatan menggelar seminar hasil riset keperawatan komunitas yang diikuti mahasiswa semester akhir.\n\nTopik yang dipaparkan meliputi upaya pencegahan penyakit tidak menular, perilaku hidup bersih dan sehat, serta pemanfaatan teknologi sederhana dalam pemantauan kesehatan keluarga.\n\nDosen penguji memberikan masukan metodologi agar hasil riset dapat dipublikasikan pada jurnal ilmiah nasional maupun prosiding seminar.",
                'published_at' => '2026-11-12',
                'author' => 'Humas STIKes Banua Sehat',
            ],
            [
                'slug' => 'pendaftaran-penempatan-stase-klinik-semester-genap-2026-2027',
                'type' => Post::TYPE_PENGUMUMAN,
                'category' => 'Praktik Klinik',
                'title' => 'Pendaftaran Penempatan Stase Klinik Semester Genap 2026/2027',
                'content' => "Seluruh mahasiswa semester VI yang akan mengikuti stase klinik semester genap 2026/2027 wajib melakukan pendaftaran penempatan lahan praktik melalui formulir yang tersedia di bagian akademik.\n\nMahasiswa dapat melihat daftar lahan praktik aktif beserta kapasitas dan program studi yang dilayani pada halaman Lahan Praktik Klinik di portal ini.\n\nBatas akhir pemilihan lahan praktik adalah 10 Januari 2027 pukul 23.59 WITA. Keterlambatan pengisian akan memengaruhi jadwal pembekalan dan penerbitan surat pengantar praktik.",
                'published_at' => '2026-12-24',
                'author' => 'Bagian Akademik STIKes Banua Sehat',
            ],
            [
                'slug' => 'pembukaan-pmb-gelombang-i-jalur-prestasi-akademik',
                'type' => Post::TYPE_PENGUMUMAN,
                'category' => 'Admisi',
                'title' => 'Pembukaan PMB Gelombang I Jalur Prestasi Akademik',
                'content' => "Penerimaan Mahasiswa Baru (PMB) STIKes Banua Sehat Gelombang I Jalur Prestasi Akademik resmi dibuka untuk program studi S1 Keperawatan, D3 Kebidanan, dan D3 Farmasi.\n\nCalon mahasiswa dapat mendaftar secara daring dan melengkapi berkas seperti rapor semester akhir, sertifikat prestasi, serta dokumen identitas.\n\nPendaftar yang menyelesaikan proses administrasi hingga 28 Februari 2027 berkesempatan memperoleh potongan biaya pengembangan institusi sesuai ketentuan yang berlaku.",
                'published_at' => '2026-12-19',
                'author' => 'Panitia PMB STIKes Banua Sehat',
            ],
            [
                'slug' => 'jadwal-yudisium-dan-sumpah-profesi-tenaga-kesehatan',
                'type' => Post::TYPE_PENGUMUMAN,
                'category' => 'Akademik',
                'title' => 'Jadwal Yudisium dan Sumpah Profesi Tenaga Kesehatan',
                'content' => "Yudisium dan upacara sumpah profesi tenaga kesehatan periode Desember 2026 akan dilaksanakan di Auditorium Kampus Utama STIKes Banua Sehat.\n\nKegiatan dimulai pukul 08.30 WITA dan dihadiri oleh wisudawan, orang tua, dosen, serta perwakilan lahan praktik mitra.\n\nPeserta dimohon hadir 30 menit lebih awal dengan mengenakan pakaian resmi yang telah ditentukan dan membawa kartu peserta yudisium.",
                'published_at' => '2026-12-12',
                'author' => 'Bagian Akademik STIKes Banua Sehat',
            ],
            [
                'slug' => 'pendaftaran-beasiswa-prestasi-semester-genap-2026-2027',
                'type' => Post::TYPE_PENGUMUMAN,
                'category' => 'Beasiswa',
                'title' => 'Pendaftaran Beasiswa Prestasi Semester Genap 2026/2027',
                'content' => "STIKes Banua Sehat membuka pendaftaran Beasiswa Prestasi bagi mahasiswa aktif semester II hingga semester VI untuk periode semester genap 2026/2027.\n\nPenilaian beasiswa mempertimbangkan indeks prestasi kumulatif, keaktifan organisasi, prestasi lomba, serta kemampuan memenuhi ketentuan administrasi keuangan.\n\nBerkas pendaftaran diserahkan ke bagian kemahasiswaan paling lambat 20 Januari 2027 dan akan diseleksi oleh tim beasiswa institusi.",
                'published_at' => '2026-12-05',
                'author' => 'Bagian Kemahasiswaan STIKes Banua Sehat',
            ],
            [
                'slug' => 'pengisian-krs-dan-verifikasi-dosen-wali',
                'type' => Post::TYPE_PENGUMUMAN,
                'category' => 'Akademik',
                'title' => 'Pengisian KRS dan Verifikasi Dosen Wali',
                'content' => "Pengisian Kartu Rencana Studi (KRS) semester genap 2026/2027 dibuka pada 5 hingga 16 Januari 2027 melalui sistem informasi akademik.\n\nMahasiswa wajib berkonsultasi dengan dosen wali sebelum melakukan verifikasi KRS dan memastikan tidak ada mata kuliah prasyarat yang tertinggal.\n\nKRS yang telah diverifikasi dosen wali menjadi dasar pencetakan tagihan dan pencatatan presensi perkuliahan.",
                'published_at' => '2026-11-25',
                'author' => 'Bagian Akademik STIKes Banua Sehat',
            ],
            [
                'slug' => 'pembekalan-etika-profesi-dan-keselamatan-pasien-sebelum-stase-klinik',
                'type' => Post::TYPE_PENGUMUMAN,
                'category' => 'Praktik Klinik',
                'title' => 'Pembekalan Etika Profesi dan Keselamatan Pasien sebelum Stase Klinik',
                'content' => "Sebelum memasuki lahan praktik klinik, seluruh mahasiswa wajib mengikuti pembekalan etika profesi dan keselamatan pasien yang diselenggarakan oleh bagian akademik bersama koordinator praktik.\n\nMateri pembekalan mencakup komunikasi terapeutik, identifikasi pasien, kebersihan tangan, pelaporan insiden keselamatan pasien, serta tata tertib di lahan praktik mitra.\n\nKehadiran pada seluruh sesi pembekalan menjadi syarat penerbitan surat pengantar stase klinik dan penilaian sikap profesional.",
                'published_at' => '2026-11-15',
                'author' => 'Koordinator Praktik Klinik STIKes Banua Sehat',
            ],
        ];

        foreach ($posts as $post) {
            $owner = $post['type'] === Post::TYPE_PENGUMUMAN ? $editor : $admin;

            Post::query()->updateOrCreate(
                ['slug' => $post['slug']],
                [
                    'user_id' => $owner->id,
                    'title' => $post['title'],
                    'type' => $post['type'],
                    'category' => $post['category'],
                    'content' => $post['content'],
                    'image' => null,
                    'published_at' => $post['published_at'],
                    'author' => $post['author'],
                ]
            );
        }
    }
}
