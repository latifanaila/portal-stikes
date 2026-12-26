<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'institution' => 'STIKes Banua Sehat',
            'tagline' => 'Sekolah Tinggi Ilmu Kesehatan',
            'address' => 'Jl. A. Yani Km 32, Loktabat Selatan, Kota Banjarbaru, Kalimantan Selatan 70712',
            'email' => 'info@stikesbanuasehat.ac.id',
            'phone' => '(0511) 477-2890',
            'hero_badge' => 'Terakreditasi Unggul & Berbasis Klinik',
            'hero_title' => 'Mencetak Tenaga Kesehatan Profesional, Humanis, dan Siap Mengabdi',
            'hero_description' => 'STIKes Banua Sehat memadukan kurikulum berbasis kompetensi klinis, laboratorium simulasi modern, dan jejaring rumah sakit mitra terkemuka di Kalimantan Selatan.',
            'chair_name' => 'Dr. Hj. Ratna Kusuma, S.Kep., M.Kes.',
            'chair_role' => 'Ketua STIKes Banua Sehat',
            'chair_period' => 'Periode 2024-2028',
            'chair_title' => 'Komitmen Mutu Pendidikan Kesehatan untuk Masyarakat Banua',
            'chair_message' => 'Selamat datang di portal resmi STIKes Banua Sehat. Kami percaya pendidikan kesehatan yang bermutu lahir dari keseimbangan antara penguasaan ilmu pengetahuan, etika profesi, dan pengalaman praktik klinik langsung di fasilitas layanan kesehatan terpercaya.',
            'vision' => 'Menjadi Sekolah Tinggi Ilmu Kesehatan Unggul, Beretika, dan Berdaya Saing di Tingkat Nasional pada Tahun 2035',
            'vision_note' => 'Berorientasi pada penguatan pelayanan kesehatan berbasis bukti dan kearifan lokal lahan basah.',
            'mission_title' => 'Pilar Penyelenggaraan Tri Dharma Perguruan Tinggi',
            'missions' => json_encode([
                'Menyelenggarakan pendidikan tinggi kesehatan yang adaptif terhadap standar kompetensi klinis nasional.',
                'Mengembangkan penelitian terapan di bidang keperawatan, kebidanan, dan farmasi komunitas.',
                'Memperluas kemitraan strategis dengan rumah sakit, puskesmas, klinik, dan apotek sebagai lahan praktik.',
            ], JSON_UNESCAPED_UNICODE),
        ];

        foreach ($settings as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
