@extends('layouts.public', ['title' => $program['name'], 'description' => $program['description']])

@section('content')
    @php
        $iconBox = match ($program['tone'] ?? 'primary') {
            'tertiary' => 'bg-tertiary-container text-on-tertiary-container',
            default => 'bg-primary-container text-on-primary-container',
        };
    @endphp

    <div class="max-w-7xl mx-auto px-4 md:px-8 py-8 md:py-12 flex flex-col gap-6 md:gap-gutter-xl">
        <a href="{{ route('study-programs.index') }}" class="inline-flex items-center gap-1 self-start font-label text-label-lg text-primary hover:underline">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Daftar Program Studi</span>
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-gutter-xl items-start">
            <article class="lg:col-span-8 bg-surface rounded-lg lg:rounded-xl border border-outline-variant p-5 md:p-8 shadow-sm flex flex-col gap-6">
                <header class="flex flex-col gap-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <div class="w-12 h-12 rounded-md {{ $iconBox }} flex items-center justify-center shrink-0">
                            <x-icon :name="$program['icon']" class="w-6 h-6" />
                        </div>
                        <x-badge :tone="$program['accreditation_tone'] ?? 'primary'">{{ $program['accreditation'] }}</x-badge>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="font-label text-label-md text-primary">{{ $program['level'] }}</span>
                        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface text-balance">{{ $program['name'] }}</h1>
                    </div>
                    <p class="font-body text-body-md md:text-body-lg text-on-surface-variant text-pretty">{{ $program['description'] }}</p>
                </header>

                <dl class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                    <div class="rounded-lg bg-background border border-outline-variant p-3">
                        <dt class="font-label text-label-md text-outline">Jenjang</dt>
                        <dd class="font-headline text-title-md text-on-surface mt-1">{{ $program['level'] }}</dd>
                    </div>
                    <div class="rounded-lg bg-background border border-outline-variant p-3">
                        <dt class="font-label text-label-md text-outline">Gelar</dt>
                        <dd class="font-headline text-title-md text-on-surface mt-1">{{ $program['degree'] }}</dd>
                    </div>
                    <div class="rounded-lg bg-background border border-outline-variant p-3">
                        <dt class="font-label text-label-md text-outline">Masa Studi</dt>
                        <dd class="font-headline text-title-md text-on-surface mt-1">{{ $program['duration'] }}</dd>
                    </div>
                    <div class="rounded-lg bg-background border border-outline-variant p-3">
                        <dt class="font-label text-label-md text-outline">Lahan Praktik Aktif</dt>
                        <dd class="font-headline text-title-md text-on-surface mt-1 tabular-nums">{{ $program['practice_site_count'] }}</dd>
                    </div>
                </dl>

                <div class="pt-4 border-t border-outline-variant flex flex-col gap-3">
                    <h2 class="font-headline text-headline-sm text-on-surface">Profil Program Studi</h2>
                    @foreach ($program['overview'] as $paragraph)
                        <p class="font-body text-body-md md:text-body-lg text-on-surface-variant text-pretty">{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="pt-4 border-t border-outline-variant flex flex-col gap-3">
                    <h2 class="font-headline text-headline-sm text-on-surface">Fokus Pembelajaran</h2>
                    <ul class="grid grid-cols-1 gap-3">
                        @foreach ($program['highlights'] as $highlight)
                            <li class="flex items-start gap-2">
                                <x-icon name="check-circle" class="w-5 h-5 text-primary mt-0.5 shrink-0" />
                                <span class="font-body text-body-md text-on-surface-variant">{{ $highlight }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </article>

            <aside class="lg:col-span-4 flex flex-col gap-4">
                <div class="bg-surface rounded-lg lg:rounded-xl border border-outline-variant p-5 md:p-6 flex flex-col gap-4 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-headline text-title-lg text-on-surface">Lahan Praktik Terkait</h2>
                        <x-badge tone="primary"><span class="font-mono tabular-nums">{{ $relatedSites->count() }}</span></x-badge>
                    </div>

                    @forelse ($relatedSites as $site)
                        <a href="{{ route('practice-sites.show', $site['slug']) }}"
                           class="group rounded-lg border border-outline-variant p-4 hover:border-primary transition-colors duration-150 flex flex-col gap-1">
                            <span class="font-headline text-title-md text-on-surface group-hover:text-primary transition-colors duration-150">{{ $site['name'] }}</span>
                            <span class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1">
                                <x-icon name="map-pin" class="w-4 h-4 text-outline" />
                                {{ $site['city'] }}
                            </span>
                            <span class="font-mono text-label-sm text-outline">{{ $site['type'] }} • Kapasitas {{ $site['capacity'] }}</span>
                        </a>
                    @empty
                        <p class="font-body text-body-md text-on-surface-variant">Belum ada lahan praktik aktif untuk program studi ini.</p>
                    @endforelse

                    <a href="{{ route('practice-sites.index', ['program_studi' => $program['slug']]) }}" class="font-label text-label-md text-primary inline-flex items-center gap-1 hover:underline">
                        <span>Lihat Semua Lahan Praktik</span>
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </a>
                </div>

                <div class="bg-background rounded-lg border border-outline-variant p-5 flex flex-col gap-2">
                    <span class="font-label text-label-md text-primary">Butuh Informasi Lain?</span>
                    <p class="font-body text-body-md text-on-surface-variant">Kunjungi halaman berita dan pengumuman untuk informasi akademik terbaru.</p>
                    <div class="flex flex-wrap gap-2 pt-1">
                        <a href="{{ route('posts.index') }}" class="font-label text-label-md text-primary hover:underline">Berita</a>
                        <span class="text-outline" aria-hidden="true">•</span>
                        <a href="{{ route('announcements.index') }}" class="font-label text-label-md text-primary hover:underline">Pengumuman</a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
