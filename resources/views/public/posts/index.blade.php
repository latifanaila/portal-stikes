@extends('layouts.public', [
    'title' => 'Berita',
    'description' => 'Berita terkini seputar kegiatan akademik, penelitian, pengabdian, dan kemitraan STIKes Banua Sehat.',
])

@section('content')
    <div class="max-w-7xl mx-auto px-4 md:px-8 py-8 md:py-12 flex flex-col gap-6 md:gap-gutter-xl">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5 border-b border-outline-variant pb-6">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-primary">Portal Informasi Kampus</span>
                <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Berita &amp; Pengumuman Terkini</h1>
            </div>

            <nav aria-label="Filter kategori berita" class="flex flex-wrap items-center gap-2">
                <a href="{{ route('posts.index') }}"
                   @if ($activeCategory === '') aria-current="page" @endif
                   class="px-4 py-2 rounded-full font-label text-label-md transition-colors duration-150 {{ $activeCategory === '' ? 'bg-primary text-on-primary' : 'bg-surface border border-outline-variant text-on-surface-variant hover:border-primary' }}">
                    Semua
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('posts.index', ['kategori' => $category]) }}"
                       @if ($activeCategory === $category) aria-current="page" @endif
                       class="px-4 py-2 rounded-full font-label text-label-md transition-colors duration-150 {{ $activeCategory === $category ? 'bg-primary text-on-primary' : 'bg-surface border border-outline-variant text-on-surface-variant hover:border-primary' }}">
                        {{ $category }}
                    </a>
                @endforeach
            </nav>
        </div>

        @if ($posts->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-gutter-lg items-stretch">
                @foreach ($posts as $post)
                    <x-post-card :post="$post" cta="Baca Detail" />
                @endforeach
            </div>
        @else
            <div class="bg-surface rounded-lg border border-outline-variant p-8 text-center flex flex-col items-center gap-3">
                <x-icon name="book" class="w-8 h-8 text-outline" />
                <p class="font-body text-body-lg text-on-surface-variant">Belum ada berita untuk kategori ini.</p>
                <a href="{{ route('posts.index') }}" class="font-label text-label-md text-primary hover:underline">Tampilkan semua berita</a>
            </div>
        @endif

        <x-pagination :paginator="$posts" label="berita" />
    </div>
@endsection
