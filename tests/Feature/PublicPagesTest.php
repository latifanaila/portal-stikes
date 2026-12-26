<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'seeding.admin_password' => 'rahasia-admin-test',
            'seeding.editor_password' => 'rahasia-editor-test',
        ]);

        $this->seed();
    }

    public function test_beranda_menampilkan_seluruh_bagian_utama(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('STIKes Banua Sehat');
        $response->assertSee('Sambutan Ketua');
        $response->assertSee('Berita Terbaru');
        $response->assertSee('Pengumuman');
        $response->assertSee('Visi Institusi');
        $response->assertSee('Program Studi Unggulan');
        $response->assertSee('Fasilitas Penunjang Pembelajaran');
        $response->assertSee('Portal Akademik');
    }

    public function test_daftar_berita_dapat_difilter_dan_dipaginasi(): void
    {
        $this->get('/berita')
            ->assertOk()
            ->assertSee('Berita &amp; Pengumuman Terkini', false)
            ->assertSee('dari 8 berita');

        $this->get('/berita?kategori=Penelitian')
            ->assertOk()
            ->assertSee('Inovasi Formulasi Herbal Lahan Basah oleh Prodi D3 Farmasi')
            ->assertDontSee('Sertifikasi Bantuan Hidup Dasar (BHD) Angkatan XIV');

        $this->get('/berita?page=2')
            ->assertOk()
            ->assertSee('Seminar Hasil Riset Keperawatan Komunitas Mahasiswa Semester Akhir')
            ->assertSee('Menampilkan 7–8 dari 8 berita');
    }

    public function test_detail_berita_dapat_dibuka_dan_slug_tidak_dikenal_404(): void
    {
        $this->get('/berita/mahasiswa-s1-keperawatan-raih-kelulusan-uji-kompetensi-98-persen')
            ->assertOk()
            ->assertSee('Kembali ke Daftar Berita')
            ->assertSee('Humas STIKes Banua Sehat');

        $this->get('/berita/slug-tidak-ada')->assertNotFound();
    }

    public function test_daftar_dan_detail_pengumuman(): void
    {
        $this->get('/pengumuman')
            ->assertOk()
            ->assertSee('Pengumuman Terkini')
            ->assertSee('dari 6 pengumuman');

        $this->get('/pengumuman?kategori=Admisi')
            ->assertOk()
            ->assertSee('Pembukaan PMB Gelombang I Jalur Prestasi Akademik')
            ->assertDontSee('Jadwal Yudisium dan Sumpah Profesi Tenaga Kesehatan');

        $this->get('/pengumuman/pendaftaran-penempatan-stase-klinik-semester-genap-2026-2027')
            ->assertOk()
            ->assertSee('Kembali ke Daftar Pengumuman')
            ->assertSee('Bagian Akademik STIKes Banua Sehat');

        $this->get('/pengumuman/slug-tidak-ada')->assertNotFound();
    }

    public function test_daftar_dan_detail_program_studi(): void
    {
        $this->get('/program-studi')
            ->assertOk()
            ->assertSee('S1 Keperawatan')
            ->assertSee('D3 Kebidanan')
            ->assertSee('D3 Farmasi');

        $this->get('/program-studi/s1-keperawatan')
            ->assertOk()
            ->assertSee('Profil Program Studi')
            ->assertSee('Lahan Praktik Terkait')
            ->assertSee('RSUD Banua Sehat Pusat');

        $this->get('/program-studi/slug-tidak-ada')->assertNotFound();
    }

    public function test_daftar_lahan_praktik_dengan_filter_dan_detail(): void
    {
        $this->get('/lahan-praktik')
            ->assertOk()
            ->assertSee('Lahan Praktik Klinik')
            ->assertSee('dari 9 lahan praktik')
            ->assertDontSee('Klinik Mitra Lama');

        $this->get('/lahan-praktik?program_studi=d3-farmasi')
            ->assertOk()
            ->assertSee('Apotek Sehat Mandiri')
            ->assertDontSee('Puskesmas Loktabat Utara')
            ->assertSee('Menampilkan lahan praktik untuk');

        $this->get('/lahan-praktik/rsud-banua-sehat-pusat')
            ->assertOk()
            ->assertSee('Kembali ke Lahan Praktik Klinik')
            ->assertSee('Ns. Ahmad Fauzi');

        $this->get('/lahan-praktik/klinik-mitra-lama')->assertNotFound();
        $this->get('/lahan-praktik/slug-tidak-ada')->assertNotFound();
    }
}
