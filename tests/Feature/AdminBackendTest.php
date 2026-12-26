<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Post;
use App\Models\PracticeSite;
use App\Models\Setting;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBackendTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function editor(): User
    {
        return User::factory()->editor()->create();
    }

    public function test_tamu_diarahkan_ke_login_saat_mengakses_admin(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/admin/practice-sites')->assertRedirect(route('login'));
        $this->get('/admin/users')->assertRedirect(route('login'));
        $this->post('/admin/posts', [])->assertRedirect(route('login'));
    }

    public function test_editor_mendapat_403_pada_manajemen_pengguna_dan_modul_admin_lain(): void
    {
        $editor = $this->editor();
        $program = StudyProgram::factory()->create();

        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/users/create')->assertForbidden();
        $this->actingAs($editor)->post('/admin/users', [
            'name' => 'User Baru',
            'email' => 'baru@stikes.test',
            'role' => 'admin',
            'password' => 'password123',
        ])->assertForbidden();
        $this->actingAs($editor)->get('/admin/practice-sites')->assertForbidden();
        $this->actingAs($editor)->get('/admin/practice-sites/create')->assertForbidden();
        $this->actingAs($editor)->post('/admin/practice-sites', [])->assertForbidden();
        $this->actingAs($editor)->get('/admin/study-programs')->assertForbidden();
        $this->actingAs($editor)->get('/admin/facilities')->assertForbidden();
        $this->actingAs($editor)->get('/admin/settings')->assertForbidden();

        $this->actingAs($editor)->get('/admin')->assertOk();
        $this->actingAs($editor)->get('/admin/posts')->assertOk();
        $this->actingAs($editor)->get('/admin/posts/create')->assertOk();
    }

    public function test_admin_dapat_menambah_lahan_praktik_dengan_gambar(): void
    {
        Storage::fake('public');
        config(['media.media_disk' => 'public']);

        $admin = $this->admin();
        $program = StudyProgram::factory()->create();
        $image = UploadedFile::fake()->image('lahan-praktik.jpg', 800, 600)->size(500);

        $response = $this->actingAs($admin)->post('/admin/practice-sites', [
            'name' => 'Rumah Sakit Uji Coba',
            'code' => 'LP-RS-100',
            'type' => 'Rumah Sakit',
            'city' => 'Kota Banjarbaru',
            'address' => 'Jl. Uji Coba No. 1, Banjarbaru',
            'supervisor' => 'Ns. Pembimbing Uji',
            'capacity' => 20,
            'description' => 'Lahan praktik untuk kebutuhan pengujian fitur.',
            'study_program_ids' => [$program->id],
            'is_active' => '1',
            'image' => $image,
        ]);

        $response->assertRedirect(route('admin.practice-sites.index'));
        $response->assertSessionHasNoErrors();

        $site = PracticeSite::query()->where('name', 'Rumah Sakit Uji Coba')->firstOrFail();

        $this->assertSame('rumah-sakit-uji-coba', $site->slug);
        $this->assertTrue($site->is_active);
        $this->assertSame(20, $site->capacity);
        $this->assertNotNull($site->image);
        Storage::disk('public')->assertExists($site->image);
        $this->assertDatabaseHas('practice_site_study_program', [
            'practice_site_id' => $site->id,
            'study_program_id' => $program->id,
        ]);
    }

    public function test_validasi_menolak_data_kosong(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/practice-sites', [])
            ->assertSessionHasErrors(['name', 'type', 'address', 'city', 'supervisor', 'capacity', 'description', 'study_program_ids']);

        $this->actingAs($admin)->post('/admin/study-programs', [])
            ->assertSessionHasErrors(['name', 'level', 'description']);

        $this->actingAs($admin)->post('/admin/posts', [])
            ->assertSessionHasErrors(['title', 'type', 'content']);

        $this->actingAs($admin)->post('/admin/facilities', [])
            ->assertSessionHasErrors(['name', 'description']);

        $this->actingAs($admin)->post('/admin/users', [])
            ->assertSessionHasErrors(['name', 'email', 'role', 'password']);

        $this->assertDatabaseCount('practice_sites', 0);
        $this->assertDatabaseCount('study_programs', 0);
        $this->assertDatabaseCount('posts', 0);
        $this->assertDatabaseCount('facilities', 0);
    }

    public function test_lahan_praktik_nonaktif_tidak_tampil_di_publik_dan_detailnya_404(): void
    {
        $program = StudyProgram::factory()->create();

        $active = PracticeSite::factory()->create([
            'name' => 'Lahan Aktif Terlihat',
            'study_program_id' => $program->id,
            'is_active' => true,
        ]);

        $inactive = PracticeSite::factory()->inactive()->create([
            'name' => 'Lahan Nonaktif Tersembunyi',
            'study_program_id' => $program->id,
        ]);

        $this->get('/lahan-praktik')
            ->assertOk()
            ->assertSee('Lahan Aktif Terlihat')
            ->assertDontSee('Lahan Nonaktif Tersembunyi');

        $this->get('/lahan-praktik/'.$inactive->slug)->assertNotFound();
        $this->get('/lahan-praktik/'.$active->slug)->assertOk()->assertSee('Lahan Aktif Terlihat');
    }

    public function test_slug_unik_otomatis_untuk_konten_dan_lahan(): void
    {
        $admin = $this->admin();
        $program = StudyProgram::factory()->create();

        $payload = [
            'title' => 'Judul Konten Sama',
            'type' => 'berita',
            'content' => "Paragraf pertama.\n\nParagraf kedua.",
            'published_at' => '2026-12-20',
        ];

        $this->actingAs($admin)->post('/admin/posts', $payload)->assertRedirect();
        $this->actingAs($admin)->post('/admin/posts', $payload)->assertRedirect();

        $slugs = Post::query()->orderBy('id')->pluck('slug')->all();
        $this->assertCount(2, $slugs);
        $this->assertSame('judul-konten-sama', $slugs[0]);
        $this->assertSame('judul-konten-sama-2', $slugs[1]);

        $sitePayload = [
            'name' => 'Klinik Nama Sama',
            'type' => 'Klinik',
            'city' => 'Kota Banjarmasin',
            'address' => 'Jl. Sama No. 1',
            'supervisor' => 'Ns. Sama',
            'capacity' => 10,
            'description' => 'Deskripsi lahan.',
            'study_program_ids' => [$program->id],
        ];

        $this->actingAs($admin)->post('/admin/practice-sites', $sitePayload)->assertRedirect();
        $this->actingAs($admin)->post('/admin/practice-sites', $sitePayload)->assertRedirect();

        $siteSlugs = PracticeSite::query()->orderBy('id')->pluck('slug')->all();
        $this->assertSame(['klinik-nama-sama', 'klinik-nama-sama-2'], $siteSlugs);
    }

    public function test_login_logout_manual_dan_pembatasan_percobaan_login(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'login-test@stikes.test',
            'password' => Hash::make('sandi-rahasia'),
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'sandi-rahasia',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->from('/login')->post('/login', [
                'email' => $user->email,
                'password' => 'sandi-salah',
            ])->assertSessionHasErrors('email');
        }

        $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'sandi-salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertStringContainsString(
            'Terlalu banyak percobaan login',
            session('errors')->first('email')
        );
    }

    public function test_editor_dapat_mengelola_konten_tetapi_admin_mengelola_semua_modul(): void
    {
        $editor = $this->editor();

        $this->actingAs($editor)->post('/admin/posts', [
            'title' => 'Berita dari Editor',
            'type' => 'berita',
            'category' => 'Akademik',
            'content' => 'Isi berita yang dibuat oleh editor.',
            'published_at' => '2026-12-25',
        ])->assertRedirect(route('admin.posts.index', ['type' => 'berita']));

        $post = Post::query()->where('title', 'Berita dari Editor')->firstOrFail();
        $this->assertSame($editor->id, $post->user_id);

        $admin = $this->admin();
        $program = StudyProgram::factory()->create();

        $this->actingAs($admin)->post('/admin/facilities', [
            'name' => 'Laboratorium Uji',
            'description' => 'Fasilitas laboratorium untuk pengujian.',
        ])->assertRedirect(route('admin.facilities.index'));

        $this->assertDatabaseHas('facilities', ['name' => 'Laboratorium Uji']);

        $this->actingAs($admin)->put('/admin/settings', [
            'chair_name' => 'Ketua Baru',
            'chair_role' => 'Ketua STIKes',
            'chair_period' => '2026-2030',
            'chair_title' => 'Judul Sambutan Baru',
            'chair_message' => 'Isi sambutan baru.',
            'vision' => 'Visi Baru',
            'vision_note' => 'Catatan visi baru.',
            'mission_title' => 'Judul Misi Baru',
            'missions' => "Misi satu.\nMisi dua.",
        ])->assertRedirect(route('admin.settings.edit'));

        $this->assertSame('Ketua Baru', Setting::getValue('chair_name'));
        $this->assertSame('Misi satu.', Setting::allValues()['missions'][0]);

        $this->actingAs($admin)->put('/admin/study-programs/'.$program->id, [
            'name' => 'Program Studi Diperbarui',
            'level' => 'Sarjana (S1)',
            'description' => 'Deskripsi program studi diperbarui.',
        ])->assertRedirect(route('admin.study-programs.index'));

        $this->assertDatabaseHas('study_programs', ['id' => $program->id, 'name' => 'Program Studi Diperbarui']);
    }

    public function test_validasi_upload_gambar_menolak_format_salah_dan_lebih_dari_2mb(): void
    {
        Storage::fake('public');
        config(['media.media_disk' => 'public']);

        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/facilities', [
            'name' => 'Fasilitas Gambar Salah',
            'description' => 'Deskripsi fasilitas.',
            'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('image');

        $this->actingAs($admin)->post('/admin/facilities', [
            'name' => 'Fasilitas Gambar Besar',
            'description' => 'Deskripsi fasilitas.',
            'image' => UploadedFile::fake()->create('besar.jpg', 3000, 'image/jpeg'),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('facilities', 0);
    }
}
