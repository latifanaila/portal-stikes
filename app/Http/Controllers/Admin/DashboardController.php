<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'practice_sites' => PracticeSite::query()->count(),
            'capacity' => (int) PracticeSite::query()->sum('capacity'),
            'berita' => Post::query()->where('type', Post::TYPE_BERITA)->count(),
            'pengumuman' => Post::query()->where('type', Post::TYPE_PENGUMUMAN)->count(),
            'study_programs' => StudyProgram::query()->count(),
            'facilities' => \App\Models\Facility::query()->count(),
        ];

        $latestPracticeSites = $user->isAdmin()
            ? PracticeSite::query()->with('studyPrograms')->latest('updated_at')->take(5)->get()
            : collect();

        $latestPosts = Post::query()->latest('published_at')->take(5)->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'latestPracticeSites' => $latestPracticeSites,
            'latestPosts' => $latestPosts,
        ]);
    }
}
