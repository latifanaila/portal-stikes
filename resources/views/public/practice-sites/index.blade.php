@extends('layouts.public', [
    'title' => 'Lahan Praktik Klinik',
    'description' => 'Direktori lahan praktik klinik STIKes Banua Sehat dengan filter program studi.',
])

@section('content')
    @php
        $selectedProgramName = $selectedProgram !== ''
            ? ($studyPrograms->firstWhere('slug', $selectedProgram)['name'] ?? $selectedProgram)
            : null;
    @endphp

    <div class="max-w-7xl mx-auto px-4 md:px-8 py-8 md:py-12 flex flex-col gap-6 md:gap-gutter-xl">
        <section class="bg-surface rounded-lg lg:rounded-xl border border-outline-variant p-5 md:p-8 shadow-sm flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5 lg:gap-6">
            <div class="flex flex-col gap-1 max-w-2xl">
                <span class="font-label text-label-md text-primary">Direktori Mitra Kesehatan</span>
                <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Lahan Praktik Klinik</h1>
                <p class="font-body text-body-md text-on-surface-variant">
                    Daftar rumah sakit, puskesmas, klinik, dan apotek mitra penempatan praktik klinik mahasiswa.
                </p>
            </div>

            <form method="GET" action="{{ route('practice-sites.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-2 w-full lg:w-auto">
                <label for="filter-program-studi" class="font-label text-label-md text-on-surface-variant whitespace-nowrap">Filter Program Studi:</label>
                <select id="filter-program-studi" name="program_studi" onchange="this.form.submit()"
                        class="w-full sm:w-auto sm:min-w-56 rounded-[8px] border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    <option value="">Semua Program Studi</option>
                    @foreach ($studyPrograms as $program)
                        <option value="{{ $program['slug'] }}" @selected($selectedProgram === $program['slug'])>{{ $program['name'] }}</option>
                    @endforeach
                </select>
                <noscript>
                    <button type="submit" class="px-4 py-2.5 rounded-[8px] bg-primary text-on-primary font-label text-label-lg">Terapkan</button>
                </noscript>
            </form>
        </section>

        @if ($selectedProgramName)
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg bg-primary-container text-on-primary-container px-4 py-3">
                <p class="font-body text-body-md">
                    Menampilkan lahan praktik untuk <span class="font-label">{{ $selectedProgramName }}</span>.
                </p>
                <a href="{{ route('practice-sites.index') }}" class="font-label text-label-md text-primary hover:underline">Tampilkan semua</a>
            </div>
        @endif

        @if ($practiceSites->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-gutter-lg items-stretch">
                @foreach ($practiceSites as $site)
                    <x-practice-site-card :site="$site" />
                @endforeach
            </div>
        @else
            <div class="bg-surface rounded-lg border border-outline-variant p-8 text-center flex flex-col items-center gap-3">
                <x-icon name="hospital" class="w-8 h-8 text-outline" />
                <p class="font-body text-body-lg text-on-surface-variant">Belum ada lahan praktik aktif untuk program studi ini.</p>
                <a href="{{ route('practice-sites.index') }}" class="font-label text-label-md text-primary hover:underline">Tampilkan semua lahan praktik</a>
            </div>
        @endif

        <x-pagination :paginator="$practiceSites" label="lahan praktik" />
    </div>
@endsection
