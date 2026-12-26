<?php

namespace Database\Seeders;

use App\Models\PracticeSite;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class PracticeSiteSeeder extends Seeder
{
    public function run(): void
    {
        $programs = StudyProgram::query()->pluck('id', 'slug');

        $sites = [
            [
                'code' => 'LP-RS-001',
                'slug' => 'rsud-banua-sehat-pusat',
                'name' => 'RSUD Banua Sehat Pusat',
                'type' => 'Rumah Sakit',
                'programs' => ['s1-keperawatan', 'd3-kebidanan', 'd3-farmasi'],
                'city' => 'Kota Banjarmasin',
                'address' => 'Jl. Pendidikan Kesehatan No. 12, Sungai Baru, Kec. Banjarmasin Tengah, Kota Banjarmasin, Kalimantan Selatan 70233',
                'supervisor' => 'Ns. Ahmad Fauzi, S.Kep., M.Kep. & Bd. Siti Mariam, S.ST.',
                'capacity' => 40,
                'description' => 'RSUD Banua Sehat Pusat merupakan rumah sakit rujukan utama di Kalimantan Selatan. Mahasiswa STIKes Banua Sehat memperoleh pengalaman praktik pada unit IGD, ICU, ruang rawat inap bedah-medikal, kamar bersalin, serta instalasi farmasi rumah sakit di bawah supervisi pembimbing klinik bersertifikat.',
                'is_active' => true,
            ],
            [
                'code' => 'LP-PK-002',
                'slug' => 'puskesmas-loktabat-utara',
                'name' => 'Puskesmas Loktabat Utara',
                'type' => 'Puskesmas',
                'programs' => ['s1-keperawatan', 'd3-kebidanan'],
                'city' => 'Kota Banjarbaru',
                'address' => 'Jl. Loktabat Utara No. 8, Kec. Banjarbaru Utara, Kota Banjarbaru, Kalimantan Selatan 70714',
                'supervisor' => 'Ns. Rina Marlina, S.Kep. & Bd. Dewi Anggraini, A.Md.Keb.',
                'capacity' => 16,
                'description' => 'Puskesmas Loktabat Utara menjadi lahan praktik untuk pelayanan keperawatan komunitas, kesehatan ibu dan anak, serta program promotif dan preventif. Mahasiswa terlibat dalam kegiatan posyandu, penyuluhan kesehatan, kunjungan rumah, dan pencatatan pelaporan puskesmas.',
                'is_active' => true,
            ],
            [
                'code' => 'LP-KL-003',
                'slug' => 'klinik-bersalin-permata-bunda',
                'name' => 'Klinik Bersalin Permata Bunda',
                'type' => 'Klinik',
                'programs' => ['d3-kebidanan'],
                'city' => 'Martapura, Kab. Banjar',
                'address' => 'Jl. Sekumpul Raya No. 21, Kec. Martapura, Kab. Banjar, Kalimantan Selatan 70611',
                'supervisor' => 'Bd. Siti Mariam, S.ST. & Bd. Nur Aisyah, A.Md.Keb.',
                'capacity' => 10,
                'description' => 'Klinik Bersalin Permata Bunda memberikan pengalaman praktik kebidanan pada layanan antenatal care, persalinan, perawatan nifas, pelayanan keluarga berencana, dan edukasi kesehatan reproduksi. Mahasiswa didampingi bidan pembimbing dalam asuhan berkelanjutan kepada ibu dan bayi.',
                'is_active' => true,
            ],
            [
                'code' => 'LP-AP-004',
                'slug' => 'apotek-sehat-mandiri',
                'name' => 'Apotek Sehat Mandiri',
                'type' => 'Apotek',
                'programs' => ['d3-farmasi'],
                'city' => 'Kota Banjarmasin',
                'address' => 'Jl. Lambung Mangkurat No. 45, Kec. Banjarmasin Barat, Kota Banjarmasin, Kalimantan Selatan 70123',
                'supervisor' => 'apt. Fajar Nugraha, S.Farm. & Tanti Puspita, A.Md.Farm.',
                'capacity' => 12,
                'description' => 'Apotek Sehat Mandiri menjadi lahan praktik mahasiswa D3 Farmasi untuk mempelajari pelayanan resep, peracikan obat, manajemen stok, administrasi penjualan, serta pemberian informasi obat kepada pasien. Mahasiswa juga terlibat dalam penyusunan laporan stok obat dan kartu stok.',
                'is_active' => true,
            ],
            [
                'code' => 'LP-RS-005',
                'slug' => 'rsd-banjarbaru-sehat',
                'name' => 'RSD Banjarbaru Sehat',
                'type' => 'Rumah Sakit',
                'programs' => ['s1-keperawatan', 'd3-kebidanan'],
                'city' => 'Kota Banjarbaru',
                'address' => 'Jl. Trikora No. 17, Kec. Banjarbaru Selatan, Kota Banjarbaru, Kalimantan Selatan 70714',
                'supervisor' => 'Ns. Hendra Saputra, S.Kep., M.Kep. & Bd. Lailatul Fitri, S.ST.',
                'capacity' => 32,
                'description' => 'RSD Banjarbaru Sehat menyediakan lahan praktik pada ruang rawat inap, Instalasi Gawat Darurat, kamar bersalin, dan poliklinik rawat jalan. Mahasiswa memperoleh kesempatan mengaplikasikan asuhan keperawatan dan kebidanan pada pasien dengan beragam kondisi klinis di bawah supervisi pembimbing.',
                'is_active' => true,
            ],
            [
                'code' => 'LP-KL-006',
                'slug' => 'klinik-pratama-sahabat-banua',
                'name' => 'Klinik Pratama Sahabat Banua',
                'type' => 'Klinik',
                'programs' => ['s1-keperawatan', 'd3-farmasi'],
                'city' => 'Kota Banjarbaru',
                'address' => 'Jl. Ahmad Yani Km 34 No. 5, Kec. Banjarbaru Utara, Kota Banjarbaru, Kalimantan Selatan 70713',
                'supervisor' => 'Ns. Fitri Handayani, S.Kep. & apt. Rizky Ramadhan, S.Farm.',
                'capacity' => 14,
                'description' => 'Klinik Pratama Sahabat Banua melayani pelayanan kesehatan primer dengan fokus pada asuhan keperawatan rawat jalan dan pelayanan kefarmasian komunitas. Mahasiswa belajar melakukan pengkajian pasien, tindakan keperawatan sederhana, pelayanan resep, serta edukasi kesehatan kepada pasien.',
                'is_active' => true,
            ],
            [
                'code' => 'LP-AP-007',
                'slug' => 'apotek-banua-farma',
                'name' => 'Apotek Banua Farma',
                'type' => 'Apotek',
                'programs' => ['d3-farmasi'],
                'city' => 'Martapura, Kab. Banjar',
                'address' => 'Jl. Keraton No. 33, Kec. Martapura, Kab. Banjar, Kalimantan Selatan 70611',
                'supervisor' => 'apt. Nurul Hasanah, S.Farm.',
                'capacity' => 8,
                'description' => 'Apotek Banua Farma memberikan pengalaman praktik kefarmasian yang mencakup pelayanan obat bebas, pelayanan resep, peracikan sediaan nonsteril, dan pencatatan administrasi obat. Mahasiswa dilatih berkomunikasi dengan pasien mengenai cara penggunaan obat yang benar.',
                'is_active' => true,
            ],
            [
                'code' => 'LP-PK-008',
                'slug' => 'puskesmas-martapura-timur',
                'name' => 'Puskesmas Martapura Timur',
                'type' => 'Puskesmas',
                'programs' => ['s1-keperawatan', 'd3-kebidanan'],
                'city' => 'Martapura, Kab. Banjar',
                'address' => 'Jl. Pesayangan No. 9, Kec. Martapura Timur, Kab. Banjar, Kalimantan Selatan 70614',
                'supervisor' => 'Ns. Septia Rahmah, S.Kep. & Bd. Maya Sari, A.Md.Keb.',
                'capacity' => 18,
                'description' => 'Puskesmas Martapura Timur menjadi lahan praktik untuk keperawatan komunitas dan asuhan kebidanan berbasis masyarakat. Mahasiswa terlibat dalam pelayanan posyandu, pemeriksaan kehamilan, konseling gizi, serta program pencegahan stunting bersama tenaga kesehatan setempat.',
                'is_active' => true,
            ],
            [
                'code' => 'LP-RS-009',
                'slug' => 'rsud-kabupaten-banjar-sehat',
                'name' => 'RSUD Kabupaten Banjar Sehat',
                'type' => 'Rumah Sakit',
                'programs' => ['s1-keperawatan', 'd3-kebidanan', 'd3-farmasi'],
                'city' => 'Martapura, Kab. Banjar',
                'address' => 'Jl. Dharma Bakti No. 27, Kec. Martapura, Kab. Banjar, Kalimantan Selatan 70611',
                'supervisor' => 'Ns. Bayu Prasetyo, S.Kep., M.Kep. & apt. Indah Permata, S.Farm.',
                'capacity' => 24,
                'description' => 'RSUD Kabupaten Banjar Sehat menyediakan pengalaman praktik di instalasi rawat inap, IGD, kamar bersalin, dan instalasi farmasi rumah sakit. Mahasiswa memperoleh bimbingan langsung dari pembimbing klinik untuk meningkatkan kompetensi asuhan pasien dan keselamatan pasien.',
                'is_active' => true,
            ],
            [
                'code' => 'LP-KL-010',
                'slug' => 'klinik-mitra-lama',
                'name' => 'Klinik Mitra Lama',
                'type' => 'Klinik',
                'programs' => ['s1-keperawatan'],
                'city' => 'Kota Banjarmasin',
                'address' => 'Jl. Contoh Alamat Nonaktif No. 1, Kota Banjarmasin, Kalimantan Selatan',
                'supervisor' => 'Ns. Pembimbing Nonaktif',
                'capacity' => 6,
                'description' => 'Data contoh lahan praktik yang tidak aktif. Lahan praktik dengan is_active bernilai false tidak boleh tampil di halaman publik.',
                'is_active' => false,
            ],
        ];

        foreach ($sites as $site) {
            $programIds = collect($site['programs'])
                ->map(fn (string $slug) => $programs[$slug] ?? null)
                ->filter()
                ->values()
                ->all();

            $model = PracticeSite::query()->updateOrCreate(
                ['slug' => $site['slug']],
                [
                    'study_program_id' => $programIds[0] ?? null,
                    'code' => $site['code'],
                    'name' => $site['name'],
                    'type' => $site['type'],
                    'address' => $site['address'],
                    'city' => $site['city'],
                    'supervisor' => $site['supervisor'],
                    'capacity' => $site['capacity'],
                    'description' => $site['description'],
                    'image' => null,
                    'is_active' => $site['is_active'],
                ]
            );

            $model->studyPrograms()->sync($programIds);
        }
    }
}
