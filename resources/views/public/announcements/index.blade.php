@extends('layouts.public', [
    'title' => 'Pengumuman',
    'description' => 'Pengumuman resmi STIKes Banua Sehat untuk mahasiswa, calon mahasiswa, dan masyarakat.',
])

@section('content')
    <div class="max-w-7xl mx-auto px-4 md:px-8 py-8 md:py-12 flex flex-col gap-6 md:gap-gutter-xl">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5 border-b border-outline-variant pb-6">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-tertiary">Informasi Resmi Kampus</span>
                <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Pengumuman Terkini</h1>
            </div>

            <nav aria-label="Filter kategori pengumuman" class="flex flex-wrap items-center gap-2">
                <a href="{{ route('announcements.index') }}"
                   @if ($activeCategory === '') aria-current="page" @endif
                   class="px-4 py-2 rounded-full font-label text-label-md transition-colors duration-150 {{ $activeCategory === '' ? 'bg-primary text-on-primary' : 'bg-surface border border-outline-variant text-on-surface-variant hover:border-primary' }}">
                    Semua
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('announcements.index', ['kategori' => $category]) }}"
                       @if ($activeCategory === $category) aria-current="page" @endif
                       class="px-4 py-2 rounded-full font-label text-label-md transition-colors duration-150 {{ $activeCategory === $category ? 'bg-primary text-on-primary' : 'bg-surface border border-outline-variant text-on-surface-variant hover:border-primary' }}">
                        {{ $category }}
                    </a>
                @endforeach
            </nav>
        </div>

        @if ($announcements->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-gutter-lg items-stretch">
                @foreach ($announcements as $announcement)
                    <x-announcement-card :announcement="$announcement" />
                @endforeach
            </div>
        @else
            <div class="bg-surface rounded-lg border border-outline-variant p-8 text-center flex flex-col items-center gap-3">
                <x-icon name="megaphone" class="w-8 h-8 text-outline" />
                <p class="font-body text-body-lg text-on-surface-variant">Belum ada pengumuman untuk kategori ini.</p>
                <a href="{{ route('announcements.index') }}" class="font-label text-label-md text-primary hover:underline">Tampilkan semua pengumuman</a>
            </div>
        @endif

        <x-pagination :paginator="$announcements" label="pengumuman" />
    </div>
@endsection
