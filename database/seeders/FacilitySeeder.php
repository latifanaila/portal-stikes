<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Lab Mini Hospital & OSCE',
                'description' => 'Ruang simulasi IGD, ICU, dan ruang bersalin berstandar uji kompetensi nasional.',
            ],
            [
                'name' => 'Lab Farmasetika Terpadu',
                'description' => 'Fasilitas peracikan, analisis kimia obat, dan simulasi pelayanan apotek komunitas.',
            ],
            [
                'name' => 'Perpustakaan Digital',
                'description' => 'Akses jurnal keperawatan, kebidanan, dan farmasi terindeks nasional maupun internasional.',
            ],
            [
                'name' => '38+ Mitra Lahan Praktik',
                'description' => 'Kerja sama aktif dengan rumah sakit, puskesmas, klinik, dan apotek di Kalimantan Selatan.',
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->updateOrCreate(
                ['name' => $facility['name']],
                $facility + ['image' => null]
            );
        }
    }
}
