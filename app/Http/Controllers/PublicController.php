<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PublicController extends Controller
{
    public function home()
    {
        $posts = collect($this->posts())->take(2)->values();
        $announcements = collect($this->announcements())->take(3)->values();
        $studyPrograms = collect($this->studyPrograms());
        $facilities = $this->facilities();

        return view('public.home', [
            'settings' => $this->settings(),
            'posts' => $posts,
            'announcements' => $announcements,
            'studyPrograms' => $studyPrograms,
            'facilities' => $facilities,
        ]);
    }

    public function postsIndex(Request $request)
    {
        $all = collect($this->posts());
        $categories = $all->pluck('category')->unique()->values();

        $activeCategory = trim((string) $request->query('kategori', ''));
        if (! $categories->contains($activeCategory)) {
            $activeCategory = '';
        }

        $filtered = $activeCategory !== ''
            ? $all->where('category', $activeCategory)->values()
            : $all;

        return view('public.posts.index', [
            'settings' => $this->settings(),
            'posts' => $this->paginate($filtered, $request, 6),
            'categories' => $categories,
            'activeCategory' => $activeCategory,
        ]);
    }

    public function postsShow(string $slug)
    {
        $post = collect($this->posts())->firstWhere('slug', $slug);
        abort_if(! $post, 404);

        return view('public.posts.show', [
            'settings' => $this->settings(),
            'post' => $post,
        ]);
    }

    public function announcementsIndex(Request $request)
    {
        $all = collect($this->announcements());
        $categories = $all->pluck('category')->unique()->values();

        $activeCategory = trim((string) $request->query('kategori', ''));
        if (! $categories->contains($activeCategory)) {
            $activeCategory = '';
        }

        $filtered = $activeCategory !== ''
            ? $all->where('category', $activeCategory)->values()
            : $all;

        return view('public.announcements.index', [
            'settings' => $this->settings(),
            'announcements' => $this->paginate($filtered, $request, 4),
            'categories' => $categories,
            'activeCategory' => $activeCategory,
        ]);
    }

    public function announcementsShow(string $slug)
    {
        $announcement = collect($this->announcements())->firstWhere('slug', $slug);
        abort_if(! $announcement, 404);

        return view('public.announcements.show', [
            'settings' => $this->settings(),
            'announcement' => $announcement,
        ]);
    }

    public function studyProgramsIndex()
    {
        $sites = $this->activePracticeSites();

        $programs = collect($this->studyPrograms())->map(function (array $program) use ($sites) {
            $program['practice_site_count'] = $sites
                ->filter(fn (array $site) => in_array($program['slug'], $site['program_slugs'], true))
                ->count();

            return $program;
        });

        return view('public.study-programs.index', [
            'settings' => $this->settings(),
            'studyPrograms' => $programs,
        ]);
    }

    public function studyProgramsShow(string $slug)
    {
        $program = collect($this->studyPrograms())->firstWhere('slug', $slug);
        abort_if(! $program, 404);

        $relatedSites = $this->activePracticeSites()
            ->filter(fn (array $site) => in_array($slug, $site['program_slugs'], true))
            ->values();

        $program['practice_site_count'] = $relatedSites->count();

        return view('public.study-programs.show', [
            'settings' => $this->settings(),
            'program' => $program,
            'relatedSites' => $relatedSites,
        ]);
    }

    public function practiceSitesIndex(Request $request)
    {
        $programs = collect($this->studyPrograms());
        $selectedProgram = trim((string) $request->query('program_studi', ''));

        if ($selectedProgram !== '' && ! $programs->contains('slug', $selectedProgram)) {
            $selectedProgram = '';
        }

        $sites = $this->activePracticeSites();

        if ($selectedProgram !== '') {
            $sites = $sites
                ->filter(fn (array $site) => in_array($selectedProgram, $site['program_slugs'], true))
                ->values();
        }

        return view('public.practice-sites.index', [
            'settings' => $this->settings(),
            'practiceSites' => $this->paginate($sites, $request, 6),
            'studyPrograms' => $programs,
            'selectedProgram' => $selectedProgram,
        ]);
    }

    public function practiceSitesShow(string $slug)
    {
        $site = $this->activePracticeSites()->firstWhere('slug', $slug);
        abort_if(! $site, 404);

        return view('public.practice-sites.show', [
            'settings' => $this->settings(),
            'site' => $site,
        ]);
    }

    private function paginate(Collection $items, Request $request, int $perPage = 6): LengthAwarePaginator
    {
        $total = $items->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, (int) $request->query('page', 1)), $lastPage);

        return (new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'pageName' => 'page']
        ))->withQueryString();
    }

    private function formatDate(string $date, bool $short = false): string
    {
        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return $date;
        }

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $shortMonths = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $month = (int) date('n', $timestamp);

        return date('j', $timestamp).' '.($short ? $shortMonths[$month] : $months[$month]).' '.date('Y', $timestamp);
    }

    private function decoratePost(array $post): array
    {
        $post['date_label'] = $this->formatDate($post['published_at'], true);
        $post['date_long'] = $this->formatDate($post['published_at']);

        return $post;
    }

    /**
     * Data contoh berita. Nantinya dapat diganti query Eloquent:
     * Post::where('type', 'berita')->latest('published_at')->get().
     */
    private function posts(): array
    {
        $posts = [
            [
                'slug' => 'mahasiswa-s1-keperawatan-raih-kelulusan-uji-kompetensi-98-persen',
                'type' => 'berita',
                'category' => 'Akademik',
                'category_tone' => 'primary',
                'title' => 'Mahasiswa S1 Keperawatan Raih Tingkat Kelulusan Uji Kompetensi 98%',
                'excerpt' => 'Pembekalan intensif OSCE dan pendampingan dosen klinik membuahkan hasil optimal pada periode Desember 2026.',
                'content' => [
                    'BANJARBARU — Program Studi S1 Keperawatan STIKes Banua Sehat kembali mencatatkan prestasi akademik membanggakan dengan tingkat kelulusan Uji Kompetensi sebesar 98% pada gelombang Desember 2026.',
                    'Capaian ini merupakan buah dari penguatan simulasi Objective Structured Clinical Examination (OSCE) di Laboratorium Mini Hospital kampus serta pendampingan intensif dari para pembimbing klinik di lahan praktik mitra.',
                    'Ketua Program Studi S1 Keperawatan menyampaikan bahwa seluruh lulusan kini siap mengikuti proses penempatan tenaga kesehatan di berbagai fasilitas pelayanan kesehatan di Kalimantan Selatan.',
                ],
                'published_at' => '2026-12-22',
                'author' => 'Humas STIKes Banua Sehat',
                'image' => 'nursing',
                'image_alt' => 'Ilustrasi kegiatan pembelajaran keperawatan',
            ],
            [
                'slug' => 'inovasi-formulasi-herbal-lahan-basah-prodi-d3-farmasi',
                'type' => 'berita',
                'category' => 'Penelitian',
                'category_tone' => 'tertiary',
                'title' => 'Inovasi Formulasi Herbal Lahan Basah oleh Prodi D3 Farmasi',
                'excerpt' => 'Tim riset mahasiswa mempresentasikan sediaan salep ekstrak tanaman lokal Kalimantan Selatan pada forum ilmiah regional.',
                'content' => [
                    'Tim riset mahasiswa D3 Farmasi STIKes Banua Sehat mempresentasikan hasil penelitian formulasi sediaan salep berbahan ekstrak tanaman lokal lahan basah pada forum ilmiah regional di Banjarbaru.',
                    'Penelitian ini berfokus pada uji stabilitas sediaan, standarisasi ekstrak, serta potensi aktivitas antibakteri yang bermanfaat untuk pengembangan produk kesehatan berbasis kearifan lokal.',
                    'Dosen pembimbing berharap hasil riset ini dapat dilanjutkan ke tahap uji praklinis melalui kerja sama dengan laboratorium mitra dan industri farmasi daerah.',
                ],
                'published_at' => '2026-12-18',
                'author' => 'Humas STIKes Banua Sehat',
                'image' => 'pharmacy',
                'image_alt' => 'Ilustrasi laboratorium farmasi',
            ],
            [
                'slug' => 'penandatanganan-mou-lahan-praktik-dengan-rumah-sakit-mitra',
                'type' => 'berita',
                'category' => 'Kemitraan',
                'category_tone' => 'primary',
                'title' => 'Penandatanganan MoU Lahan Praktik dengan 4 Rumah Sakit Mitra',
                'excerpt' => 'Penambahan kuota stase klinik untuk mahasiswa semester akhir S1 Keperawatan dan D3 Kebidanan.',
                'content' => [
                    'STIKes Banua Sehat menandatangani nota kesepahaman dengan empat rumah sakit mitra untuk memperluas ketersediaan lahan praktik klinik bagi mahasiswa.',
                    'Kerja sama ini mencakup penambahan kuota stase klinik, penyediaan pembimbing klinik bersertifikat, serta pengembangan program pelatihan bersama bagi dosen dan tenaga kesehatan.',
                    'Seluruh lahan praktik yang aktif dapat dilihat mahasiswa melalui direktori Lahan Praktik Klinik pada portal ini, lengkap dengan informasi kapasitas dan program studi yang dilayani.',
                ],
                'published_at' => '2026-12-14',
                'author' => 'Humas STIKes Banua Sehat',
                'image' => 'hospital',
                'image_alt' => 'Ilustrasi gedung rumah sakit mitra',
            ],
            [
                'slug' => 'pemeriksaan-kesehatan-gratis-edukasi-stunting-martapura',
                'type' => 'berita',
                'category' => 'Pengabdian',
                'category_tone' => 'tertiary',
                'title' => 'Pemeriksaan Kesehatan Gratis & Edukasi Stunting di Martapura',
                'excerpt' => 'Dosen dan mahasiswa D3 Kebidanan berkolaborasi bersama tenaga puskesmas setempat.',
                'content' => [
                    'Dosen dan mahasiswa D3 Kebidanan STIKes Banua Sehat menggelar pemeriksaan kesehatan gratis serta edukasi pencegahan stunting bagi warga di kawasan Martapura, Kabupaten Banjar.',
                    'Kegiatan meliputi penimbangan balita, konseling gizi, pemeriksaan tekanan darah, serta penyuluhan kesehatan ibu dan anak yang dilakukan bersama tenaga kesehatan puskesmas setempat.',
                    'Program pengabdian masyarakat ini menjadi bagian dari pembelajaran berbasis komunitas yang menekankan pentingnya pelayanan promotif dan preventif bagi calon tenaga kesehatan.',
                ],
                'published_at' => '2026-12-09',
                'author' => 'Humas STIKes Banua Sehat',
                'image' => 'puskesmas',
                'image_alt' => 'Ilustrasi kegiatan pelayanan kesehatan masyarakat',
            ],
            [
                'slug' => 'lokakarya-pemutakhiran-kurikulum-rekam-medis-elektronik',
                'type' => 'berita',
                'category' => 'Akademik',
                'category_tone' => 'primary',
                'title' => 'Lokakarya Pemutakhiran Kurikulum Berbasis Rekam Medis Elektronik',
                'excerpt' => 'Mempersiapkan mahasiswa agar terbiasa dengan sistem informasi rumah sakit modern.',
                'content' => [
                    'STIKes Banua Sehat menyelenggarakan lokakarya pemutakhiran kurikulum yang mengintegrasikan literatur rekam medis elektronik ke dalam pembelajaran setiap program studi.',
                    'Kegiatan ini diikuti oleh dosen, perwakilan lahan praktik, dan alumni yang memberikan masukan mengenai kompetensi digital yang dibutuhkan tenaga kesehatan di fasilitas layanan modern.',
                    'Hasil lokakarya akan dituangkan dalam pembaruan rencana pembelajaran semester dan modul praktik laboratorium pada tahun akademik berikutnya.',
                ],
                'published_at' => '2026-12-04',
                'author' => 'Humas STIKes Banua Sehat',
                'image' => 'campus',
                'image_alt' => 'Ilustrasi kampus dan kegiatan akademik',
            ],
            [
                'slug' => 'sertifikasi-bantuan-hidup-dasar-angkatan-xiv',
                'type' => 'berita',
                'category' => 'Pelatihan',
                'category_tone' => 'secondary',
                'title' => 'Sertifikasi Bantuan Hidup Dasar (BHD) Angkatan XIV',
                'excerpt' => 'Sebanyak 140 mahasiswa mengikuti pelatihan kegawatdaruratan sebelum turun ke lahan praktik.',
                'content' => [
                    'Sebanyak 140 mahasiswa STIKes Banua Sehat mengikuti pelatihan dan sertifikasi Bantuan Hidup Dasar (BHD) Angkatan XIV yang dilaksanakan di Laboratorium Mini Hospital.',
                    'Materi pelatihan mencakup pengenalan tanda henti jantung, kompresi dada berkualitas tinggi, pemberian napas buatan, serta penggunaan Automated External Defibrillator (AED) pada simulasi kasus.',
                    'Seluruh peserta dinyatakan lulus setelah menjalani evaluasi praktik dan menerima sertifikat yang menjadi bekal kesiapan sebelum mengikuti stase klinik.',
                ],
                'published_at' => '2026-11-28',
                'author' => 'Humas STIKes Banua Sehat',
                'image' => 'nursing',
                'image_alt' => 'Ilustrasi pelatihan kegawatdaruratan',
            ],
            [
                'slug' => 'kuliah-praktik-lapangan-d3-kebidanan-puskesmas-mitra',
                'type' => 'berita',
                'category' => 'Akademik',
                'category_tone' => 'primary',
                'title' => 'Kuliah Praktik Lapangan Mahasiswa D3 Kebidanan di Puskesmas Mitra',
                'excerpt' => 'Mahasiswa diterjunkan langsung untuk mempelajari pelayanan kesehatan ibu dan anak bersama bidan pembimbing.',
                'content' => [
                    'Mahasiswa D3 Kebidanan menjalani kuliah praktik lapangan di sejumlah puskesmas mitra untuk mendalami pelayanan kesehatan ibu, anak, dan keluarga berencana.',
                    'Di bawah bimbingan bidan pembimbing, mahasiswa terlibat dalam pendampingan ibu hamil, pemeriksaan tumbuh kembang anak, serta pencatatan laporan asuhan kebidanan.',
                    'Kegiatan ini diharapkan memperkuat kompetensi komunikasi terapeutik dan pengambilan keputusan klinis sederhana di fasilitas pelayanan primer.',
                ],
                'published_at' => '2026-11-20',
                'author' => 'Humas STIKes Banua Sehat',
                'image' => 'clinic',
                'image_alt' => 'Ilustrasi pelayanan kesehatan ibu dan anak',
            ],
            [
                'slug' => 'seminar-hasil-riset-keperawatan-komunitas-mahasiswa',
                'type' => 'berita',
                'category' => 'Penelitian',
                'category_tone' => 'tertiary',
                'title' => 'Seminar Hasil Riset Keperawatan Komunitas Mahasiswa Semester Akhir',
                'excerpt' => 'Mahasiswa memaparkan hasil penelitian terkait pencegahan penyakit tidak menular di lingkungan pemukiman lahan basah.',
                'content' => [
                    'Program Studi S1 Keperawatan menggelar seminar hasil riset keperawatan komunitas yang diikuti mahasiswa semester akhir.',
                    'Topik yang dipaparkan meliputi upaya pencegahan penyakit tidak menular, perilaku hidup bersih dan sehat, serta pemanfaatan teknologi sederhana dalam pemantauan kesehatan keluarga.',
                    'Dosen penguji memberikan masukan metodologi agar hasil riset dapat dipublikasikan pada jurnal ilmiah nasional maupun prosiding seminar.',
                ],
                'published_at' => '2026-11-12',
                'author' => 'Humas STIKes Banua Sehat',
                'image' => 'campus',
                'image_alt' => 'Ilustrasi kegiatan seminar akademik',
            ],
        ];

        return array_map(fn (array $post) => $this->decoratePost($post), $posts);
    }

    /**
     * Data contoh pengumuman. Nantinya dapat diganti query Eloquent:
     * Post::where('type', 'pengumuman')->latest('published_at')->get().
     */
    private function announcements(): array
    {
        $announcements = [
            [
                'slug' => 'pendaftaran-penempatan-stase-klinik-semester-genap-2026-2027',
                'type' => 'pengumuman',
                'category' => 'Praktik Klinik',
                'category_tone' => 'tertiary',
                'title' => 'Pendaftaran Penempatan Stase Klinik Semester Genap 2026/2027',
                'excerpt' => 'Mahasiswa semester VI wajib memilih lahan praktik paling lambat 10 Januari 2027.',
                'content' => [
                    'Seluruh mahasiswa semester VI yang akan mengikuti stase klinik semester genap 2026/2027 wajib melakukan pendaftaran penempatan lahan praktik melalui formulir yang tersedia di bagian akademik.',
                    'Mahasiswa dapat melihat daftar lahan praktik aktif beserta kapasitas dan program studi yang dilayani pada halaman Lahan Praktik Klinik di portal ini.',
                    'Batas akhir pemilihan lahan praktik adalah 10 Januari 2027 pukul 23.59 WITA. Keterlambatan pengisian akan memengaruhi jadwal pembekalan dan penerbitan surat pengantar praktik.',
                ],
                'published_at' => '2026-12-24',
                'author' => 'Bagian Akademik STIKes Banua Sehat',
                'image' => 'hospital',
                'image_alt' => 'Ilustrasi penempatan praktik klinik',
            ],
            [
                'slug' => 'pembukaan-pmb-gelombang-i-jalur-prestasi-akademik',
                'type' => 'pengumuman',
                'category' => 'Admisi',
                'category_tone' => 'primary',
                'title' => 'Pembukaan PMB Gelombang I Jalur Prestasi Akademik',
                'excerpt' => 'Tersedia potongan biaya pengembangan institusi bagi pendaftar hingga 28 Februari 2027.',
                'content' => [
                    'Penerimaan Mahasiswa Baru (PMB) STIKes Banua Sehat Gelombang I Jalur Prestasi Akademik resmi dibuka untuk program studi S1 Keperawatan, D3 Kebidanan, dan D3 Farmasi.',
                    'Calon mahasiswa dapat mendaftar secara daring dan melengkapi berkas seperti rapor semester akhir, sertifikat prestasi, serta dokumen identitas.',
                    'Pendaftar yang menyelesaikan proses administrasi hingga 28 Februari 2027 berkesempatan memperoleh potongan biaya pengembangan institusi sesuai ketentuan yang berlaku.',
                ],
                'published_at' => '2026-12-19',
                'author' => 'Panitia PMB STIKes Banua Sehat',
                'image' => 'campus',
                'image_alt' => 'Ilustrasi penerimaan mahasiswa baru',
            ],
            [
                'slug' => 'jadwal-yudisium-dan-sumpah-profesi-tenaga-kesehatan',
                'type' => 'pengumuman',
                'category' => 'Akademik',
                'category_tone' => 'secondary',
                'title' => 'Jadwal Yudisium dan Sumpah Profesi Tenaga Kesehatan',
                'excerpt' => 'Pelaksanaan bertempat di Auditorium Kampus Utama pukul 08.30 WITA.',
                'content' => [
                    'Yudisium dan upacara sumpah profesi tenaga kesehatan periode Desember 2026 akan dilaksanakan di Auditorium Kampus Utama STIKes Banua Sehat.',
                    'Kegiatan dimulai pukul 08.30 WITA dan dihadiri oleh wisudawan, orang tua, dosen, serta perwakilan lahan praktik mitra.',
                    'Peserta dimohon hadir 30 menit lebih awal dengan mengenakan pakaian resmi yang telah ditentukan dan membawa kartu peserta yudisium.',
                ],
                'published_at' => '2026-12-12',
                'author' => 'Bagian Akademik STIKes Banua Sehat',
                'image' => 'campus',
                'image_alt' => 'Ilustrasi kegiatan yudisium',
            ],
            [
                'slug' => 'pendaftaran-beasiswa-prestasi-semester-genap-2026-2027',
                'type' => 'pengumuman',
                'category' => 'Beasiswa',
                'category_tone' => 'tertiary',
                'title' => 'Pendaftaran Beasiswa Prestasi Semester Genap 2026/2027',
                'excerpt' => 'Mahasiswa berprestasi akademik dan nonakademik dapat mengajukan berkas hingga 20 Januari 2027.',
                'content' => [
                    'STIKes Banua Sehat membuka pendaftaran Beasiswa Prestasi bagi mahasiswa aktif semester II hingga semester VI untuk periode semester genap 2026/2027.',
                    'Penilaian beasiswa mempertimbangkan indeks prestasi kumulatif, keaktifan organisasi, prestasi lomba, serta kemampuan memenuhi ketentuan administrasi keuangan.',
                    'Berkas pendaftaran diserahkan ke bagian kemahasiswaan paling lambat 20 Januari 2027 dan akan diseleksi oleh tim beasiswa institusi.',
                ],
                'published_at' => '2026-12-05',
                'author' => 'Bagian Kemahasiswaan STIKes Banua Sehat',
                'image' => 'campus',
                'image_alt' => 'Ilustrasi beasiswa mahasiswa',
            ],
            [
                'slug' => 'pengisian-krs-dan-verifikasi-dosen-wali',
                'type' => 'pengumuman',
                'category' => 'Akademik',
                'category_tone' => 'primary',
                'title' => 'Pengisian KRS dan Verifikasi Dosen Wali',
                'excerpt' => 'Pengisian KRS semester genap dibuka 5 hingga 16 Januari 2027 melalui sistem akademik.',
                'content' => [
                    'Pengisian Kartu Rencana Studi (KRS) semester genap 2026/2027 dibuka pada 5 hingga 16 Januari 2027 melalui sistem informasi akademik.',
                    'Mahasiswa wajib berkonsultasi dengan dosen wali sebelum melakukan verifikasi KRS dan memastikan tidak ada mata kuliah prasyarat yang tertinggal.',
                    'KRS yang telah diverifikasi dosen wali menjadi dasar pencetakan tagihan dan pencatatan presensi perkuliahan.',
                ],
                'published_at' => '2026-11-25',
                'author' => 'Bagian Akademik STIKes Banua Sehat',
                'image' => 'campus',
                'image_alt' => 'Ilustrasi pengisian kartu rencana studi',
            ],
            [
                'slug' => 'pembekalan-etika-profesi-dan-keselamatan-pasien-sebelum-stase-klinik',
                'type' => 'pengumuman',
                'category' => 'Praktik Klinik',
                'category_tone' => 'secondary',
                'title' => 'Pembekalan Etika Profesi dan Keselamatan Pasien sebelum Stase Klinik',
                'excerpt' => 'Wajib diikuti seluruh mahasiswa yang akan ditempatkan di lahan praktik klinik.',
                'content' => [
                    'Sebelum memasuki lahan praktik klinik, seluruh mahasiswa wajib mengikuti pembekalan etika profesi dan keselamatan pasien yang diselenggarakan oleh bagian akademik bersama koordinator praktik.',
                    'Materi pembekalan mencakup komunikasi terapeutik, identifikasi pasien, kebersihan tangan, pelaporan insiden keselamatan pasien, serta tata tertib di lahan praktik mitra.',
                    'Kehadiran pada seluruh sesi pembekalan menjadi syarat penerbitan surat pengantar stase klinik dan penilaian sikap profesional.',
                ],
                'published_at' => '2026-11-15',
                'author' => 'Koordinator Praktik Klinik STIKes Banua Sehat',
                'image' => 'clinic',
                'image_alt' => 'Ilustrasi pembekalan praktik klinik',
            ],
        ];

        return array_map(fn (array $announcement) => $this->decoratePost($announcement), $announcements);
    }

    /**
     * Data contoh program studi. Nantinya dapat diganti query Eloquent:
     * StudyProgram::all().
     */
    private function studyPrograms(): array
    {
        return [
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
    }

    /**
     * Data contoh fasilitas. Nantinya dapat diganti query Eloquent:
     * Facility::all().
     */
    private function facilities(): array
    {
        return [
            [
                'name' => 'Lab Mini Hospital & OSCE',
                'description' => 'Ruang simulasi IGD, ICU, dan ruang bersalin berstandar uji kompetensi nasional.',
                'icon' => 'activity',
            ],
            [
                'name' => 'Lab Farmasetika Terpadu',
                'description' => 'Fasilitas peracikan, analisis kimia obat, dan simulasi pelayanan apotek komunitas.',
                'icon' => 'flask',
            ],
            [
                'name' => 'Perpustakaan Digital',
                'description' => 'Akses jurnal keperawatan, kebidanan, dan farmasi terindeks nasional maupun internasional.',
                'icon' => 'book',
            ],
            [
                'name' => '38+ Mitra Lahan Praktik',
                'description' => 'Kerja sama aktif dengan rumah sakit, puskesmas, klinik, dan apotek di Kalimantan Selatan.',
                'icon' => 'building',
            ],
        ];
    }

    /**
     * Data contoh lahan praktik. Nantinya dapat diganti query Eloquent:
     * PracticeSite::where('is_active', true)->with('studyProgram')->get().
     */
    private function practiceSites(): array
    {
        return [
            [
                'code' => 'LP-RS-001',
                'slug' => 'rsud-banua-sehat-pusat',
                'name' => 'RSUD Banua Sehat Pusat',
                'type' => 'Rumah Sakit',
                'type_tone' => 'primary',
                'program_slugs' => ['s1-keperawatan', 'd3-kebidanan', 'd3-farmasi'],
                'city' => 'Kota Banjarmasin',
                'address' => 'Jl. Pendidikan Kesehatan No. 12, Sungai Baru, Kec. Banjarmasin Tengah, Kota Banjarmasin, Kalimantan Selatan 70233',
                'supervisor' => 'Ns. Ahmad Fauzi, S.Kep., M.Kep. & Bd. Siti Mariam, S.ST.',
                'capacity' => 40,
                'description' => 'RSUD Banua Sehat Pusat merupakan rumah sakit rujukan utama di Kalimantan Selatan. Mahasiswa STIKes Banua Sehat memperoleh pengalaman praktik pada unit IGD, ICU, ruang rawat inap bedah-medikal, kamar bersalin, serta instalasi farmasi rumah sakit di bawah supervisi pembimbing klinik bersertifikat.',
                'image' => 'hospital',
                'image_alt' => 'Ilustrasi lahan praktik rumah sakit',
                'is_active' => true,
            ],
            [
                'code' => 'LP-PK-002',
                'slug' => 'puskesmas-loktabat-utara',
                'name' => 'Puskesmas Loktabat Utara',
                'type' => 'Puskesmas',
                'type_tone' => 'tertiary',
                'program_slugs' => ['s1-keperawatan', 'd3-kebidanan'],
                'city' => 'Kota Banjarbaru',
                'address' => 'Jl. Loktabat Utara No. 8, Kec. Banjarbaru Utara, Kota Banjarbaru, Kalimantan Selatan 70714',
                'supervisor' => 'Ns. Rina Marlina, S.Kep. & Bd. Dewi Anggraini, A.Md.Keb.',
                'capacity' => 16,
                'description' => 'Puskesmas Loktabat Utara menjadi lahan praktik untuk pelayanan keperawatan komunitas, kesehatan ibu dan anak, serta program promotif dan preventif. Mahasiswa terlibat dalam kegiatan posyandu, penyuluhan kesehatan, kunjungan rumah, dan pencatatan pelaporan puskesmas.',
                'image' => 'puskesmas',
                'image_alt' => 'Ilustrasi lahan praktik puskesmas',
                'is_active' => true,
            ],
            [
                'code' => 'LP-KL-003',
                'slug' => 'klinik-bersalin-permata-bunda',
                'name' => 'Klinik Bersalin Permata Bunda',
                'type' => 'Klinik',
                'type_tone' => 'secondary',
                'program_slugs' => ['d3-kebidanan'],
                'city' => 'Martapura, Kab. Banjar',
                'address' => 'Jl. Sekumpul Raya No. 21, Kec. Martapura, Kab. Banjar, Kalimantan Selatan 70611',
                'supervisor' => 'Bd. Siti Mariam, S.ST. & Bd. Nur Aisyah, A.Md.Keb.',
                'capacity' => 10,
                'description' => 'Klinik Bersalin Permata Bunda memberikan pengalaman praktik kebidanan pada layanan antenatal care, persalinan, perawatan nifas, pelayanan keluarga berencana, dan edukasi kesehatan reproduksi. Mahasiswa didampingi bidan pembimbing dalam asuhan berkelanjutan kepada ibu dan bayi.',
                'image' => 'clinic',
                'image_alt' => 'Ilustrasi lahan praktik klinik bersalin',
                'is_active' => true,
            ],
            [
                'code' => 'LP-AP-004',
                'slug' => 'apotek-sehat-mandiri',
                'name' => 'Apotek Sehat Mandiri',
                'type' => 'Apotek',
                'type_tone' => 'tertiary',
                'program_slugs' => ['d3-farmasi'],
                'city' => 'Kota Banjarmasin',
                'address' => 'Jl. Lambung Mangkurat No. 45, Kec. Banjarmasin Barat, Kota Banjarmasin, Kalimantan Selatan 70123',
                'supervisor' => 'apt. Fajar Nugraha, S.Farm. & Tanti Puspita, A.Md.Farm.',
                'capacity' => 12,
                'description' => 'Apotek Sehat Mandiri menjadi lahan praktik mahasiswa D3 Farmasi untuk mempelajari pelayanan resep, peracikan obat, manajemen stok, administrasi penjualan, serta pemberian informasi obat kepada pasien. Mahasiswa juga terlibat dalam penyusunan laporan stok obat dan kartu stok.',
                'image' => 'apotek',
                'image_alt' => 'Ilustrasi lahan praktik apotek',
                'is_active' => true,
            ],
            [
                'code' => 'LP-RS-005',
                'slug' => 'rsd-banjarbaru-sehat',
                'name' => 'RSD Banjarbaru Sehat',
                'type' => 'Rumah Sakit',
                'type_tone' => 'primary',
                'program_slugs' => ['s1-keperawatan', 'd3-kebidanan'],
                'city' => 'Kota Banjarbaru',
                'address' => 'Jl. Trikora No. 17, Kec. Banjarbaru Selatan, Kota Banjarbaru, Kalimantan Selatan 70714',
                'supervisor' => 'Ns. Hendra Saputra, S.Kep., M.Kep. & Bd. Lailatul Fitri, S.ST.',
                'capacity' => 32,
                'description' => 'RSD Banjarbaru Sehat menyediakan lahan praktik pada ruang rawat inap, Instalasi Gawat Darurat, kamar bersalin, dan poliklinik rawat jalan. Mahasiswa memperoleh kesempatan mengaplikasikan asuhan keperawatan dan kebidanan pada pasien dengan beragam kondisi klinis di bawah supervisi pembimbing.',
                'image' => 'hospital',
                'image_alt' => 'Ilustrasi lahan praktik rumah sakit daerah',
                'is_active' => true,
            ],
            [
                'code' => 'LP-KL-006',
                'slug' => 'klinik-pratama-sahabat-banua',
                'name' => 'Klinik Pratama Sahabat Banua',
                'type' => 'Klinik',
                'type_tone' => 'secondary',
                'program_slugs' => ['s1-keperawatan', 'd3-farmasi'],
                'city' => 'Kota Banjarbaru',
                'address' => 'Jl. Ahmad Yani Km 34 No. 5, Kec. Banjarbaru Utara, Kota Banjarbaru, Kalimantan Selatan 70713',
                'supervisor' => 'Ns. Fitri Handayani, S.Kep. & apt. Rizky Ramadhan, S.Farm.',
                'capacity' => 14,
                'description' => 'Klinik Pratama Sahabat Banua melayani pelayanan kesehatan primer dengan fokus pada asuhan keperawatan rawat jalan dan pelayanan kefarmasian komunitas. Mahasiswa belajar melakukan pengkajian pasien, tindakan keperawatan sederhana, pelayanan resep, serta edukasi kesehatan kepada pasien.',
                'image' => 'clinic',
                'image_alt' => 'Ilustrasi lahan praktik klinik pratama',
                'is_active' => true,
            ],
            [
                'code' => 'LP-AP-007',
                'slug' => 'apotek-banua-farma',
                'name' => 'Apotek Banua Farma',
                'type' => 'Apotek',
                'type_tone' => 'tertiary',
                'program_slugs' => ['d3-farmasi'],
                'city' => 'Martapura, Kab. Banjar',
                'address' => 'Jl. Keraton No. 33, Kec. Martapura, Kab. Banjar, Kalimantan Selatan 70611',
                'supervisor' => 'apt. Nurul Hasanah, S.Farm.',
                'capacity' => 8,
                'description' => 'Apotek Banua Farma memberikan pengalaman praktik kefarmasian yang mencakup pelayanan obat bebas, pelayanan resep, peracikan sediaan nonsteril, dan pencatatan administrasi obat. Mahasiswa dilatih berkomunikasi dengan pasien mengenai cara penggunaan obat yang benar.',
                'image' => 'apotek',
                'image_alt' => 'Ilustrasi lahan praktik apotek',
                'is_active' => true,
            ],
            [
                'code' => 'LP-PK-008',
                'slug' => 'puskesmas-martapura-timur',
                'name' => 'Puskesmas Martapura Timur',
                'type' => 'Puskesmas',
                'type_tone' => 'tertiary',
                'program_slugs' => ['s1-keperawatan', 'd3-kebidanan'],
                'city' => 'Martapura, Kab. Banjar',
                'address' => 'Jl. Pesayangan No. 9, Kec. Martapura Timur, Kab. Banjar, Kalimantan Selatan 70614',
                'supervisor' => 'Ns. Septia Rahmah, S.Kep. & Bd. Maya Sari, A.Md.Keb.',
                'capacity' => 18,
                'description' => 'Puskesmas Martapura Timur menjadi lahan praktik untuk keperawatan komunitas dan asuhan kebidanan berbasis masyarakat. Mahasiswa terlibat dalam pelayanan posyandu, pemeriksaan kehamilan, konseling gizi, serta program pencegahan stunting bersama tenaga kesehatan setempat.',
                'image' => 'puskesmas',
                'image_alt' => 'Ilustrasi lahan praktik puskesmas',
                'is_active' => true,
            ],
            [
                'code' => 'LP-RS-009',
                'slug' => 'rsud-kabupaten-banjar-sehat',
                'name' => 'RSUD Kabupaten Banjar Sehat',
                'type' => 'Rumah Sakit',
                'type_tone' => 'primary',
                'program_slugs' => ['s1-keperawatan', 'd3-kebidanan', 'd3-farmasi'],
                'city' => 'Martapura, Kab. Banjar',
                'address' => 'Jl. Dharma Bakti No. 27, Kec. Martapura, Kab. Banjar, Kalimantan Selatan 70611',
                'supervisor' => 'Ns. Bayu Prasetyo, S.Kep., M.Kep. & apt. Indah Permata, S.Farm.',
                'capacity' => 24,
                'description' => 'RSUD Kabupaten Banjar Sehat menyediakan pengalaman praktik di instalasi rawat inap, IGD, kamar bersalin, dan instalasi farmasi rumah sakit. Mahasiswa memperoleh bimbingan langsung dari pembimbing klinik untuk meningkatkan kompetensi asuhan pasien dan keselamatan pasien.',
                'image' => 'hospital',
                'image_alt' => 'Ilustrasi lahan praktik rumah sakit kabupaten',
                'is_active' => true,
            ],
            [
                'code' => 'LP-KL-010',
                'slug' => 'klinik-mitra-lama',
                'name' => 'Klinik Mitra Lama',
                'type' => 'Klinik',
                'type_tone' => 'secondary',
                'program_slugs' => ['s1-keperawatan'],
                'city' => 'Kota Banjarmasin',
                'address' => 'Jl. Contoh Alamat Nonaktif No. 1, Kota Banjarmasin, Kalimantan Selatan',
                'supervisor' => 'Ns. Pembimbing Nonaktif',
                'capacity' => 6,
                'description' => 'Data contoh lahan praktik yang tidak aktif. Lahan praktik dengan is_active bernilai false tidak boleh tampil di halaman publik.',
                'image' => 'clinic',
                'image_alt' => 'Ilustrasi lahan praktik tidak aktif',
                'is_active' => false,
            ],
        ];
    }

    private function activePracticeSites(): Collection
    {
        $programNames = collect($this->studyPrograms())->pluck('name', 'slug');

        return collect($this->practiceSites())
            ->where('is_active', true)
            ->map(function (array $site) use ($programNames) {
                $site['program_names'] = collect($site['program_slugs'])
                    ->map(fn (string $slug) => $programNames[$slug] ?? $slug)
                    ->implode(', ');

                return $site;
            })
            ->values();
    }

    /**
     * Data contoh pengaturan situs (sambutan, visi, misi, identitas).
     * Nantinya dapat diganti query Eloquent: Setting::pluck('value', 'key').
     */
    private function settings(): array
    {
        return [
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
            'chair_period' => 'Periode 2024–2028',
            'chair_title' => 'Komitmen Mutu Pendidikan Kesehatan untuk Masyarakat Banua',
            'chair_message' => '“Selamat datang di portal resmi STIKes Banua Sehat. Kami percaya pendidikan kesehatan yang bermutu lahir dari keseimbangan antara penguasaan ilmu pengetahuan, etika profesi, dan pengalaman praktik klinik langsung di fasilitas layanan kesehatan terpercaya.”',
            'vision' => 'Menjadi Sekolah Tinggi Ilmu Kesehatan Unggul, Beretika, dan Berdaya Saing di Tingkat Nasional pada Tahun 2035',
            'vision_note' => 'Berorientasi pada penguatan pelayanan kesehatan berbasis bukti dan kearifan lokal lahan basah.',
            'mission_title' => 'Pilar Penyelenggaraan Tri Dharma Perguruan Tinggi',
            'missions' => [
                'Menyelenggarakan pendidikan tinggi kesehatan yang adaptif terhadap standar kompetensi klinis nasional.',
                'Mengembangkan penelitian terapan di bidang keperawatan, kebidanan, dan farmasi komunitas.',
                'Memperluas kemitraan strategis dengan rumah sakit, puskesmas, klinik, dan apotek sebagai lahan praktik.',
            ],
        ];
    }
}
