@extends('layouts.public', [
    'title' => 'Program Studi',
    'description' => 'Program studi S1 Keperawatan, D3 Kebidanan, dan D3 Farmasi di STIKes Banua Sehat.',
])

@section('content')
    <div class="max-w-7xl mx-auto px-4 md:px-8 py-8 md:py-12 flex flex-col gap-6 md:gap-gutter-xl">
        <div class="flex flex-col gap-2 border-b border-outline-variant pb-6">
            <span class="font-label text-label-md text-primary">Pendidikan Vokasi &amp; Sarjana</span>
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Program Studi</h1>
            <p class="font-body text-body-md text-on-surface-variant max-w-2xl">
                Tiga program studi terakreditasi dengan kurikulum terintegrasi praktik klinik sejak semester awal.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-gutter-lg items-stretch">
            @foreach ($studyPrograms as $program)
                <x-study-program-card :program="$program" />
            @endforeach
        </div>
    </div>
@endsection
