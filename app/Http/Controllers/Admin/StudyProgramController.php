<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $programs = StudyProgram::query()
            ->withCount('practiceSites')
            ->orderBy('name')
            ->paginate(8)
            ->withQueryString();

        return view('admin.study-programs.index', [
            'programs' => $programs,
        ]);
    }

    public function create(): View
    {
        return view('admin.study-programs.form', [
            'program' => new StudyProgram([
                'accreditation_tone' => 'primary',
                'tone' => 'primary',
                'icon' => 'activity',
            ]),
        ]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        StudyProgram::query()->create($this->prepareData($request));

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.form', [
            'program' => $studyProgram,
        ]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->update($this->prepareData($request));

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->delete();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil dihapus.');
    }

    private function prepareData(StudyProgramRequest $request): array
    {
        $data = $request->validated();

        $data['overview'] = $this->splitLines($data['overview'] ?? '');
        $data['highlights'] = $this->splitLines($data['highlights'] ?? '');
        $data['accreditation_tone'] = $data['accreditation_tone'] ?? 'primary';
        $data['tone'] = $data['tone'] ?? 'primary';
        $data['icon'] = $data['icon'] ?? 'activity';

        return $data;
    }

    private function splitLines(?string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n+/', trim((string) $text)))
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }
}
