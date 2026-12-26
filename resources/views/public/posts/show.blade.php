@extends('layouts.public', ['title' => $post['title'], 'description' => $post['excerpt']])

@section('content')
    <div class="max-w-5xl mx-auto px-4 md:px-8 py-8 md:py-12 flex flex-col gap-6 md:gap-gutter-xl">
        <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1 self-start font-label text-label-lg text-primary hover:underline">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Daftar Berita</span>
        </a>

        <article class="bg-surface rounded-lg lg:rounded-xl border border-outline-variant p-5 md:p-8 shadow-sm flex flex-col gap-6">
            <header class="flex flex-col gap-3 md:gap-4">
                <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
                    <x-badge :tone="$post['category_tone']">{{ $post['category'] }}</x-badge>
                    <span class="font-mono text-label-sm text-outline tabular-nums">{{ $post['date_long'] }}</span>
                    <span class="font-body text-body-sm text-on-surface-variant">Oleh: {{ $post['author'] }}</span>
                </div>
                <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface text-balance">
                    {{ $post['title'] }}
                </h1>
            </header>

            <div class="rounded-lg overflow-hidden border border-outline-variant bg-surface-container-low">
                <x-placeholder :variant="$post['image']" :path="$post['image_path'] ?? null" :alt="$post['image_alt']" class="w-full h-56 sm:h-72 lg:h-96" />
            </div>

            <div class="flex flex-col gap-4 max-w-prose">
                @foreach ($post['content'] as $index => $paragraph)
                    <p class="font-body text-body-md sm:text-body-lg {{ $index === 0 ? 'text-on-surface' : 'text-on-surface-variant' }} text-pretty">
                        {{ $paragraph }}
                    </p>
                @endforeach
            </div>
        </article>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-[8px] bg-surface text-primary border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-150">
                <x-icon name="arrow-left" class="w-4 h-4" />
                <span>Semua Berita</span>
            </a>
            <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-[8px] bg-surface text-on-surface-variant border border-outline-variant font-label text-label-lg hover:border-primary hover:text-primary transition-colors duration-150">
                <span>Lihat Pengumuman</span>
                <x-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>
    </div>
@endsection
