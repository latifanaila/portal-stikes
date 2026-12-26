<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'slug' => 's1-keperawatan',
                'name' => 'S1 Keperawatan',
                'level' => 'Sarjana (S1)',
                'degree' => 'S.Kep',
                'duration' => '8 Semester',
                'accreditation' => 'Akreditasi B / Baik Sekali',
                'accreditation_tone' => 'primary',
                'icon' => 'activity',
                'tone' => 'primary',
                'description' => 'Menyiapkan perawat profesional dengan penguasaan asuhan keperawatan medikal bedah, gawat darurat, dan komunitas.',
                'overview' => [
                    'Program Studi S1 Keperawatan STIKes Banua Sehat menyelenggarakan pendidikan sarjana keperawatan yang memadukan penguasaan konsep keilmuan dengan pengalaman praktik klinik sejak semester awal.',
                    'Kurikulum dirancang mengacu pada standar kompetensi perawat nasional serta kebutuhan pelayanan kesehatan di fasilitas primer, rumah sakit, dan komunitas, khususnya di wilayah lahan basah Kalimantan Selatan.',
                    'Mahasiswa dibimbing oleh dosen berpengalaman dan pembimbing klinik di lahan praktik mitra untuk mengembangkan kemampuan asuhan keperawatan berbasis bukti, komunikasi terapeutik, dan etika profesi.',
                ],
                'highlights' => [
                    'Pembelajaran berorientasi pada asuhan keperawatan medikal bedah, gawat darurat, dan keperawatan komunitas.',
                    'Praktik simulasi di Laboratorium Mini Hospital dan OSCE sebelum penempatan stase klinik.',
                    'Penguatan riset keperawatan dan pengabdian masyarakat berbasis masalah kesehatan daerah.',
                ],
            ],
            [
                'slug' => 'd3-kebidanan',
                'name' => 'D3 Kebidanan',
                'level' => 'Diploma Tiga (D3)',
                'degree' => 'A.Md.Keb',
                'duration' => '6 Semester',
                'accreditation' => 'Akreditasi Baik Sekali',
                'accreditation_tone' => 'tertiary',
                'icon' => 'heart',
                'tone' => 'tertiary',
                'description' => 'Membentuk bidan vokasi terampil dalam pelayanan kesehatan ibu, anak, persalinan aman, dan kesehatan reproduksi keluarga.',
                'overview' => [
                    'Program Studi D3 Kebidanan STIKes Banua Sehat membentuk bidan vokasi yang terampil dan beretika dalam memberikan asuhan kebidanan komprehensif kepada perempuan sepanjang siklus kehidupan.',
                    'Pembelajaran menekankan kompetensi pemeriksaan kehamilan, pertolongan persalinan aman, perawatan bayi baru lahir, pelayanan keluarga berencana, serta deteksi dini komplikasi maternal dan neonatal.',
                    'Mahasiswa menjalani praktik di klinik bersalin, puskesmas, dan rumah sakit mitra di bawah bimbingan bidan pembimbing dan dosen klinik.',
                ],
                'highlights' => [
                    'Asuhan kebidanan berkelanjutan pada ibu hamil, bersalin, nifas, dan bayi baru lahir.',
                    'Praktik komunitas untuk promotif dan preventif kesehatan ibu dan anak.',
                    'Komunikasi terapeutik dan konseling kesehatan reproduksi keluarga.',
                ],
            ],
            [
                'slug' => 'd3-farmasi',
                'name' => 'D3 Farmasi',
                'level' => 'Diploma Tiga (D3)',
                'degree' => 'A.Md.Farm',
                'duration' => '6 Semester',
                'accreditation' => 'Akreditasi Baik Sekali',
                'accreditation_tone' => 'primary',
                'icon' => 'pill',
                'tone' => 'primary',
                'description' => 'Menguasai pelayanan kefarmasian klinis, manajemen logistik obat, serta peracikan sediaan farmasi di apotek dan rumah sakit.',
                'overview' => [
                    'Program Studi D3 Farmasi STIKes Banua Sehat menyiapkan tenaga teknis kefarmasian yang kompeten dalam pelayanan obat dan perbekalan farmasi di apotek, rumah sakit, puskesmas, dan industri farmasi.',
                    'Kurikulum mencakup ilmu kefarmasian dasar, farmasetika, farmakologi, manajemen logistik obat, pelayanan informasi obat, serta praktik peracikan sediaan farmasi.',
                    'Mahasiswa dilatih melakukan komunikasi pelayanan kefarmasian kepada pasien, pencatatan administrasi obat, dan pengelolaan stok obat yang aman serta sesuai regulasi.',
                ],
                'highlights' => [
                    'Peracikan sediaan farmasi dan pelayanan resep di laboratorium farmasetika terpadu.',
                    'Manajemen logistik obat serta administrasi pelayanan apotek dan instalasi farmasi rumah sakit.',
                    'Edukasi penggunaan obat yang rasional kepada pasien dan masyarakat.',
                ],
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::query()->updateOrCreate(
                ['slug' => $program['slug']],
                $program
            );
        }
    }
}
