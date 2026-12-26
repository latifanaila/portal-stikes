@extends('layouts.public', ['title' => 'Beranda'])

@section('content')
    {{-- Hero --}}
    <section class="bg-surface border-b border-outline-variant py-10 sm:py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 md:px-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-gutter-xl items-center">
            <div class="order-1 lg:order-2 lg:col-span-6">
                <div class="rounded-lg lg:rounded-xl overflow-hidden border border-outline-variant shadow-sm bg-surface-container-low">
                    <x-placeholder variant="campus" alt="Ilustrasi kampus STIKes Banua Sehat" class="w-full h-48 sm:h-64 lg:h-96" />
                </div>
            </div>

            <div class="order-2 lg:order-1 lg:col-span-6 flex flex-col gap-4 lg:gap-gutter-lg">
                <x-badge tone="tertiary" class="self-start">
                    <x-icon name="shield-check" class="w-4 h-4" />
                    <span>{{ $settings['hero_badge'] }}</span>
                </x-badge>
                <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">
                    {{ $settings['hero_title'] }}
                </h1>
                <p class="font-body text-body-md lg:text-body-lg text-on-surface-variant max-w-prose text-pretty">
                    {{ $settings['hero_description'] }}
                </p>
                <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2 sm:gap-gutter-md pt-1 lg:pt-2">
                    <a href="{{ route('study-programs.index') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-[8px] bg-primary text-on-primary font-label text-label-lg hover:opacity-90 transition-opacity duration-150">
                        <span>Lihat Program Studi</span>
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </a>
                    <a href="{{ route('practice-sites.index') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-[8px] bg-surface text-primary border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-150">
                        <x-icon name="hospital" class="w-4 h-4" />
                        <span>Lahan Praktik Klinik</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Sambutan Ketua --}}
    <section class="py-10 md:py-section">
        <div class="max-w-7xl mx-auto px-4 md:px-8">
            <div class="bg-surface rounded-lg lg:rounded-xl border border-outline-variant p-5 md:p-8 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-gutter-xl items-center">
                <div class="hidden lg:block lg:col-span-4">
                    <div class="rounded-lg overflow-hidden border border-outline-variant">
                        <x-placeholder variant="portrait" :alt="'Ilustrasi '.$settings['chair_name']" class="w-full h-80" />
                    </div>
                </div>

                <div class="lg:col-span-8 flex flex-col gap-4 lg:gap-gutter-md">
                    <div class="flex items-center gap-4 lg:hidden">
                        <div class="w-16 h-16 rounded-full overflow-hidden border border-outline-variant shrink-0">
                            <x-placeholder variant="portrait" :alt="'Ilustrasi '.$settings['chair_name']" class="w-full h-full" />
                        </div>
                        <div>
                            <span class="block font-label text-label-sm text-primary">Sambutan Ketua</span>
                            <p class="font-headline text-title-lg text-on-surface">{{ $settings['chair_name'] }}</p>
                        </div>
                    </div>

                    <div class="hidden lg:block self-start">
                        <x-badge tone="primary">Sambutan Ketua</x-badge>
                    </div>

                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">
                        {{ $settings['chair_title'] }}
                    </h2>
                    <p class="font-body text-body-md lg:text-body-lg text-on-surface-variant text-pretty">
                        {{ $settings['chair_message'] }}
                    </p>
                    <div class="pt-3 lg:pt-4 border-t border-outline-variant flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <p class="font-headline text-title-lg text-on-surface">{{ $settings['chair_name'] }}</p>
                            <p class="font-body text-body-md text-on-surface-variant">{{ $settings['chair_role'] }}</p>
                        </div>
                        <span class="self-start sm:self-auto font-mono text-label-sm text-primary bg-primary-container px-3 py-1 rounded-full">
                            {{ $settings['chair_period'] }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Berita Terbaru & Pengumuman --}}
    <section id="berita" class="py-10 md:py-section bg-surface border-y border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 md:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-gutter-xl items-start">
                <div class="lg:col-span-8 flex flex-col gap-4 lg:gap-gutter-lg">
                    <div class="flex items-end justify-between gap-4">
                        <div>
                            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Berita Terbaru</h2>
                            <p class="font-body text-body-md text-on-surface-variant mt-1">Kabar kegiatan akademik, pengabdian masyarakat, dan prestasi mahasiswa.</p>
                        </div>
                        <a href="{{ route('posts.index') }}" class="hidden sm:inline-flex items-center gap-1 font-label text-label-lg text-primary hover:underline whitespace-nowrap">
                            <span>Semua Berita</span>
                            <x-icon name="arrow-right" class="w-4 h-4" />
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 lg:gap-gutter-lg items-stretch">
                        @foreach ($posts as $post)
                            <x-post-card :post="$post" />
                        @endforeach
                    </div>

                    <a href="{{ route('posts.index') }}" class="sm:hidden inline-flex items-center gap-1 self-start font-label text-label-md text-primary hover:underline">
                        <span>Lihat Semua Berita</span>
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </a>
                </div>

                <div class="lg:col-span-4 flex flex-col gap-4 lg:gap-gutter-lg">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <x-icon name="megaphone" class="w-5 h-5 text-tertiary" />
                            <h2 class="font-headline text-headline-md text-on-surface">Pengumuman</h2>
                        </div>
                        <a href="{{ route('announcements.index') }}" class="font-label text-label-md text-primary inline-flex items-center gap-1 hover:underline whitespace-nowrap">
                            <span>Semua</span>
                            <x-icon name="arrow-right" class="w-4 h-4" />
                        </a>
                    </div>

                    <div class="grid grid-cols-1 gap-3 lg:gap-gutter-md">
                        @foreach ($announcements as $announcement)
                            <x-announcement-card :announcement="$announcement" />
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="py-10 md:py-section">
        <div class="max-w-7xl mx-auto px-4 md:px-8 grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-gutter-lg items-stretch">
            <div class="lg:col-span-5 bg-primary text-on-primary rounded-lg lg:rounded-xl p-5 md:p-8 flex flex-col justify-between gap-4">
                <div class="flex flex-col gap-4">
                    <span class="inline-flex self-start px-3 py-1 rounded-full bg-surface text-primary font-mono text-label-sm">Visi Institusi</span>
                    <h2 class="font-headline text-headline-md text-on-primary text-balance">{{ $settings['vision'] }}</h2>
                </div>
                <p class="font-body text-body-md text-primary-container">{{ $settings['vision_note'] }}</p>
            </div>

            <div class="lg:col-span-7 bg-surface rounded-lg lg:rounded-xl border border-outline-variant p-5 md:p-8 flex flex-col gap-4">
                <x-badge tone="tertiary" class="self-start font-mono">Misi Strategis</x-badge>
                <h2 class="font-headline text-headline-md text-on-surface">{{ $settings['mission_title'] }}</h2>
                <ul class="grid grid-cols-1 gap-4">
                    @foreach ($settings['missions'] as $mission)
                        <li class="flex items-start gap-2">
                            <x-icon name="check-circle" class="w-5 h-5 text-primary mt-0.5 shrink-0" />
                            <span class="font-body text-body-md text-on-surface-variant">{{ $mission }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Program Studi --}}
    <section id="program-studi" class="py-10 md:py-section bg-surface border-y border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 md:px-8 flex flex-col gap-6 lg:gap-gutter-xl">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
                <div class="flex flex-col gap-1">
                    <span class="font-label text-label-md text-primary">Pendidikan Vokasi &amp; Sarjana</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Program Studi Unggulan</h2>
                </div>
                <p class="font-body text-body-md text-on-surface-variant max-w-md sm:text-right">
                    Tiga program studi terakreditasi dengan kurikulum terintegrasi praktik klinik sejak semester awal.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 lg:gap-gutter-lg items-stretch">
                @foreach ($studyPrograms as $program)
                    <x-study-program-card :program="$program" link-mode="practice" background="background" />
                @endforeach
            </div>

            <a href="{{ route('study-programs.index') }}" class="self-start font-label text-label-md text-primary inline-flex items-center gap-1 hover:underline">
                <span>Lihat Semua Program Studi</span>
                <x-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>
    </section>

    {{-- Fasilitas --}}
    <section id="fasilitas" class="py-10 md:py-section">
        <div class="max-w-7xl mx-auto px-4 md:px-8 flex flex-col gap-6 lg:gap-gutter-xl">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-primary">Sarana &amp; Prasarana</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Fasilitas Penunjang Pembelajaran</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-gutter-lg items-stretch">
                @foreach ($facilities as $facility)
                    <article class="h-full bg-surface rounded-lg border border-outline-variant p-4 sm:p-6 flex flex-col gap-2 shadow-sm">
                        @if (! empty($facility['image_path']))
                            <x-placeholder :variant="$facility['image'] ?? 'campus'" :path="$facility['image_path']" :alt="'Ilustrasi '.$facility['name']" class="w-full h-32 rounded-md mb-1" />
                        @else
                            <x-icon :name="$facility['icon']" class="w-6 h-6 text-primary" />
                        @endif
                        <h3 class="font-headline text-title-lg text-on-surface">{{ $facility['name'] }}</h3>
                        <p class="font-body text-body-md text-on-surface-variant">{{ $facility['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
