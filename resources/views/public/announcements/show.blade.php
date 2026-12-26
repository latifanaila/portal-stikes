@extends('layouts.public', ['title' => $announcement['title'], 'description' => $announcement['excerpt']])

@section('content')
    <div class="max-w-4xl mx-auto px-4 md:px-8 py-8 md:py-12 flex flex-col gap-6 md:gap-gutter-xl">
        <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-1 self-start font-label text-label-lg text-primary hover:underline">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Daftar Pengumuman</span>
        </a>

        <article class="bg-surface rounded-lg lg:rounded-xl border border-outline-variant p-5 md:p-8 shadow-sm flex flex-col gap-6">
            <header class="flex flex-col gap-3 md:gap-4">
                <div class="flex flex-col gap-2">
                    <span class="font-label text-label-md text-tertiary">Pengumuman Resmi</span>
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
                        <x-badge :tone="$announcement['category_tone']">{{ $announcement['category'] }}</x-badge>
                        <span class="font-mono text-label-sm text-outline tabular-nums">{{ $announcement['date_long'] }}</span>
                    </div>
                </div>
                <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface text-balance">
                    {{ $announcement['title'] }}
                </h1>
                <p class="font-body text-body-md text-on-surface-variant">Diterbitkan oleh: {{ $announcement['author'] }}</p>
            </header>

            <div class="rounded-lg overflow-hidden border border-outline-variant bg-surface-container-low">
                <x-placeholder :variant="$announcement['image']" :path="$announcement['image_path'] ?? null" :alt="$announcement['image_alt']" class="w-full h-48 sm:h-64" />
            </div>

            <div class="flex flex-col gap-4 max-w-prose">
                @foreach ($announcement['content'] as $index => $paragraph)
                    <p class="font-body text-body-md sm:text-body-lg {{ $index === 0 ? 'text-on-surface' : 'text-on-surface-variant' }} text-pretty">
                        {{ $paragraph }}
                    </p>
                @endforeach
            </div>
        </article>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-[8px] bg-surface text-primary border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-150">
                <x-icon name="arrow-left" class="w-4 h-4" />
                <span>Semua Pengumuman</span>
            </a>
            <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-[8px] bg-surface text-on-surface-variant border border-outline-variant font-label text-label-lg hover:border-primary hover:text-primary transition-colors duration-150">
                <span>Lihat Berita</span>
                <x-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>
    </div>
@endsection
