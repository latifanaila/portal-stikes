<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Post;
use App\Models\PracticeSite;
use App\Models\Setting;
use App\Models\StudyProgram;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $posts = Post::query()
            ->with('user')
            ->where('type', Post::TYPE_BERITA)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(2)
            ->get()
            ->map(fn (Post $post) => $this->postToArray($post));

        $announcements = Post::query()
            ->with('user')
            ->where('type', Post::TYPE_PENGUMUMAN)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get()
            ->map(fn (Post $post) => $this->postToArray($post));

        $studyPrograms = StudyProgram::query()
            ->withCount(['practiceSites as practice_site_count' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('id')
            ->get()
            ->map(fn (StudyProgram $program) => $this->programToArray($program));

        $facilities = Facility::query()
            ->orderBy('id')
            ->get()
            ->map(fn (Facility $facility) => $this->facilityToArray($facility));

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
        $categories = Post::query()
            ->where('type', Post::TYPE_BERITA)
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $activeCategory = trim((string) $request->query('kategori', ''));
        if (! $categories->contains($activeCategory)) {
            $activeCategory = '';
        }

        $posts = Post::query()
            ->with('user')
            ->where('type', Post::TYPE_BERITA)
            ->when($activeCategory !== '', fn ($query) => $query->where('category', $activeCategory))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString()
            ->through(fn (Post $post) => $this->postToArray($post));

        return view('public.posts.index', [
            'settings' => $this->settings(),
            'posts' => $posts,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
        ]);
    }

    public function postsShow(string $slug)
    {
        $post = Post::query()
            ->with('user')
            ->where('type', Post::TYPE_BERITA)
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.posts.show', [
            'settings' => $this->settings(),
            'post' => $this->postToArray($post),
        ]);
    }

    public function announcementsIndex(Request $request)
    {
        $categories = Post::query()
            ->where('type', Post::TYPE_PENGUMUMAN)
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $activeCategory = trim((string) $request->query('kategori', ''));
        if (! $categories->contains($activeCategory)) {
            $activeCategory = '';
        }

        $announcements = Post::query()
            ->with('user')
            ->where('type', Post::TYPE_PENGUMUMAN)
            ->when($activeCategory !== '', fn ($query) => $query->where('category', $activeCategory))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(4)
            ->withQueryString()
            ->through(fn (Post $post) => $this->postToArray($post));

        return view('public.announcements.index', [
            'settings' => $this->settings(),
            'announcements' => $announcements,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
        ]);
    }

    public function announcementsShow(string $slug)
    {
        $announcement = Post::query()
            ->with('user')
            ->where('type', Post::TYPE_PENGUMUMAN)
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.announcements.show', [
            'settings' => $this->settings(),
            'announcement' => $this->postToArray($announcement),
        ]);
    }

    public function studyProgramsIndex()
    {
        $programs = StudyProgram::query()
            ->withCount(['practiceSites as practice_site_count' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('id')
            ->get()
            ->map(fn (StudyProgram $program) => $this->programToArray($program));

        return view('public.study-programs.index', [
            'settings' => $this->settings(),
            'studyPrograms' => $programs,
        ]);
    }

    public function studyProgramsShow(string $slug)
    {
        $program = StudyProgram::query()->where('slug', $slug)->firstOrFail();

        $relatedSites = $program->practiceSites()
            ->where('is_active', true)
            ->with('studyPrograms')
            ->orderBy('name')
            ->get()
            ->map(fn (PracticeSite $site) => $this->practiceSiteToArray($site));

        return view('public.study-programs.show', [
            'settings' => $this->settings(),
            'program' => $this->programToArray($program, $relatedSites->count()),
            'relatedSites' => $relatedSites,
        ]);
    }

    public function practiceSitesIndex(Request $request)
    {
        $programs = StudyProgram::query()->orderBy('id')->get();
        $selectedProgram = trim((string) $request->query('program_studi', ''));

        if ($selectedProgram !== '' && ! $programs->contains('slug', $selectedProgram)) {
            $selectedProgram = '';
        }

        $sites = PracticeSite::query()
            ->where('is_active', true)
            ->with('studyPrograms')
            ->when($selectedProgram !== '', function ($query) use ($selectedProgram) {
                $query->whereHas('studyPrograms', fn ($relation) => $relation->where('study_programs.slug', $selectedProgram));
            })
            ->orderBy('name')
            ->paginate(6)
            ->withQueryString()
            ->through(fn (PracticeSite $site) => $this->practiceSiteToArray($site));

        return view('public.practice-sites.index', [
            'settings' => $this->settings(),
            'practiceSites' => $sites,
            'studyPrograms' => $programs->map(fn (StudyProgram $program) => $this->programToArray($program)),
            'selectedProgram' => $selectedProgram,
        ]);
    }

    public function practiceSitesShow(string $slug)
    {
        $site = PracticeSite::query()
            ->where('is_active', true)
            ->where('slug', $slug)
            ->with('studyPrograms')
            ->firstOrFail();

        return view('public.practice-sites.show', [
            'settings' => $this->settings(),
            'site' => $this->practiceSiteToArray($site),
        ]);
    }

    private function settings(): array
    {
        return Setting::allValues();
    }

    private function postToArray(Post $post): array
    {
        $date = $post->published_at?->toDateString() ?? $post->created_at?->toDateString() ?? '';

        return [
            'slug' => $post->slug,
            'type' => $post->type,
            'category' => $post->category ?: ($post->type === Post::TYPE_BERITA ? 'Berita' : 'Pengumuman'),
            'category_tone' => $post->categoryTone(),
            'title' => $post->title,
            'excerpt' => $post->excerpt,
            'content' => $post->paragraphs(),
            'published_at' => $date,
            'author' => $post->author ?: ($post->user?->name ?? 'Humas STIKes Banua Sehat'),
            'image' => $post->imageVariant(),
            'image_path' => $post->image,
            'image_alt' => $post->imageAlt(),
            'date_label' => $this->formatDate($date, true),
            'date_long' => $this->formatDate($date),
        ];
    }

    private function programToArray(StudyProgram $program, ?int $practiceSiteCount = null): array
    {
        return [
            'id' => $program->id,
            'slug' => $program->slug,
            'name' => $program->name,
            'level' => $program->level,
            'degree' => $program->degree ?: '-',
            'duration' => $program->duration ?: '-',
            'accreditation' => $program->accreditation ?: 'Terakreditasi',
            'accreditation_tone' => $program->accreditation_tone ?: 'primary',
            'icon' => $program->icon ?: 'activity',
            'tone' => $program->tone ?: 'primary',
            'description' => $program->description,
            'overview' => $program->overview ?: [$program->description],
            'highlights' => $program->highlights ?: [],
            'practice_site_count' => $practiceSiteCount ?? ($program->practice_site_count ?? 0),
        ];
    }

    private function facilityToArray(Facility $facility): array
    {
        return [
            'id' => $facility->id,
            'name' => $facility->name,
            'description' => $facility->description,
            'icon' => $facility->iconName(),
            'image' => $facility->imageVariant(),
            'image_path' => $facility->image,
        ];
    }

    private function practiceSiteToArray(PracticeSite $site): array
    {
        $site->loadMissing('studyPrograms');

        return [
            'id' => $site->id,
            'code' => $site->code ?: '-',
            'slug' => $site->slug,
            'name' => $site->name,
            'type' => $site->type,
            'type_tone' => $site->typeTone(),
            'city' => $site->city,
            'address' => $site->address,
            'supervisor' => $site->supervisor,
            'capacity' => $site->capacity,
            'description' => $site->description,
            'image' => $site->imageVariant(),
            'image_path' => $site->image,
            'image_alt' => $site->imageAlt(),
            'program_slugs' => $site->studyPrograms->pluck('slug')->values()->all(),
            'program_names' => $site->studyPrograms->pluck('name')->implode(', '),
            'is_active' => $site->is_active,
            'study_program_ids' => $site->studyPrograms->pluck('id')->values()->all(),
        ];
    }

    private function formatDate(string $date, bool $short = false): string
    {
        if ($date === '') {
            return '-';
        }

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
}
