<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImages;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PracticeSiteRequest;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PracticeSiteController extends Controller
{
    use HandlesImages;

    public function index(Request $request): View
    {
        $sites = PracticeSite::query()
            ->with('studyPrograms')
            ->orderBy('name')
            ->paginate(8)
            ->withQueryString();

        return view('admin.practice-sites.index', [
            'sites' => $sites,
        ]);
    }

    public function create(): View
    {
        return view('admin.practice-sites.form', [
            'site' => new PracticeSite([
                'is_active' => true,
                'capacity' => 10,
            ]),
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
            'selectedProgramIds' => [],
        ]);
    }

    public function store(PracticeSiteRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $programIds = array_values(array_unique($data['study_program_ids']));
        unset($data['study_program_ids'], $data['study_program_id'], $data['image']);

        $data['study_program_id'] = $programIds[0] ?? null;

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'), 'practice-sites');
        }

        if (! $request->has('is_active')) {
            $data['is_active'] = true;
        } else {
            $data['is_active'] = $request->boolean('is_active');
        }

        $site = PracticeSite::query()->create($data);
        $site->studyPrograms()->sync($programIds);

        return redirect()
            ->route('admin.practice-sites.index')
            ->with('status', 'Lahan praktik berhasil ditambahkan.');
    }

    public function edit(PracticeSite $practiceSite): View
    {
        $practiceSite->loadMissing('studyPrograms');

        return view('admin.practice-sites.form', [
            'site' => $practiceSite,
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
            'selectedProgramIds' => $practiceSite->studyPrograms->pluck('id')->values()->all(),
        ]);
    }

    public function update(PracticeSiteRequest $request, PracticeSite $practiceSite): RedirectResponse
    {
        $data = $request->validated();
        $programIds = array_values(array_unique($data['study_program_ids']));
        unset($data['study_program_ids'], $data['study_program_id'], $data['image']);

        $data['study_program_id'] = $programIds[0] ?? $practiceSite->study_program_id;

        if ($request->hasFile('image')) {
            $newPath = $this->storeImage($request->file('image'), 'practice-sites');
            $this->deleteImage($practiceSite->image);
            $data['image'] = $newPath;
        }

        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }

        $practiceSite->update($data);
        $practiceSite->studyPrograms()->sync($programIds);

        return redirect()
            ->route('admin.practice-sites.index')
            ->with('status', 'Lahan praktik berhasil diperbarui.');
    }

    public function destroy(PracticeSite $practiceSite): RedirectResponse
    {
        $this->deleteImage($practiceSite->image);
        $practiceSite->delete();

        return redirect()
            ->route('admin.practice-sites.index')
            ->with('status', 'Lahan praktik berhasil dihapus.');
    }
}
