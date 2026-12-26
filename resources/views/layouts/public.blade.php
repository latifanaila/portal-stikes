@php
    $pageTitle = $title ?? 'Beranda';
    $pageDescription = $description ?? 'Portal resmi STIKes Banua Sehat: profil institusi, berita, pengumuman, program studi, dan direktori lahan praktik klinik.';
@endphp

@php
    $navItems = [
        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Berita', 'url' => route('posts.index'), 'active' => request()->routeIs('posts.*')],
        ['label' => 'Pengumuman', 'url' => route('announcements.index'), 'active' => request()->routeIs('announcements.*')],
        ['label' => 'Lahan Praktik', 'url' => route('practice-sites.index'), 'active' => request()->routeIs('practice-sites.*')],
        ['label' => 'Program Studi', 'url' => route('study-programs.index'), 'active' => request()->routeIs('study-programs.*')],
        ['label' => 'Fasilitas', 'url' => route('home').'#fasilitas', 'active' => false],
    ];

@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $pageDescription }}">
    <title>{{ $pageTitle }} — STIKes Banua Sehat</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-surface font-body antialiased">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-[8px] focus:bg-primary focus:px-4 focus:py-2 focus:font-label focus:text-label-lg focus:text-on-primary">
        Langsung ke konten utama
    </a>

    <div class="min-h-screen flex flex-col w-full overflow-x-hidden">
        <header x-data="{ open: false }" @keydown.escape.window="open = false" class="bg-surface border-b border-outline-variant sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-4 md:px-8 h-16 lg:h-20 flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2 min-w-0">
                    <span class="w-9 h-9 lg:w-10 lg:h-10 shrink-0 rounded-md bg-primary text-on-primary flex items-center justify-center">
                        <x-icon name="logo" class="w-5 h-5 lg:w-6 lg:h-6" />
                    </span>
                    <span class="flex flex-col min-w-0">
                        <span class="font-headline text-title-md lg:text-title-lg text-on-surface truncate">STIKes Banua Sehat</span>
                        <span class="hidden lg:block font-body text-body-sm text-on-surface-variant">Sekolah Tinggi Ilmu Kesehatan</span>
                    </span>
                </a>

                <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-5 xl:gap-7">
                    @foreach ($navItems as $item)
                        <a href="{{ $item['url'] }}"
                           @if ($item['active']) aria-current="page" @endif
                           class="font-label text-label-lg whitespace-nowrap border-b-2 py-1 transition-colors duration-150 {{ $item['active'] ? 'text-primary border-primary' : 'text-on-surface-variant border-transparent hover:text-primary' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}"
                       class="hidden sm:inline-flex items-center gap-1 px-4 py-2 rounded-[8px] bg-surface text-primary border border-primary font-label text-label-lg whitespace-nowrap">
                        <x-icon name="user" class="w-4 h-4" />
                        <span>Portal Admin</span>
                    </a>
                    <button type="button"
                            @click="open = !open"
                            :aria-expanded="open.toString()"
                            aria-controls="mobile-menu"
                            aria-label="Buka menu navigasi"
                            class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-[8px] bg-surface-container-low text-on-surface hover:bg-surface-container transition-colors duration-150">
                        <x-icon name="menu" class="w-6 h-6" x-show="!open" />
                        <x-icon name="x" class="w-6 h-6" x-show="open" x-cloak />
                    </button>
                </div>
            </div>

            <nav id="mobile-menu" x-show="open" x-cloak x-transition.origin.top.duration.200ms
                 aria-label="Menu Mobile"
                 class="lg:hidden px-4 pb-4 pt-2 border-t border-outline-variant bg-surface flex flex-col gap-2">
                @foreach ($navItems as $item)
                    <a href="{{ $item['url'] }}" @click="open = false"
                       class="px-3 py-2.5 rounded-[8px] font-label text-label-lg transition-colors duration-150 {{ $item['active'] ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" @click="open = false"
                   class="mt-1 px-4 py-2.5 rounded-[8px] bg-primary text-on-primary text-center font-label text-label-lg">
                    Portal Admin
                </a>
            </nav>
        </header>

        <main id="konten-utama" class="flex-1">
            @yield('content')
        </main>

        <footer class="bg-on-surface text-surface py-10 md:py-12">
            <div class="max-w-7xl mx-auto px-4 md:px-8 grid grid-cols-1 md:grid-cols-12 gap-8">
                <div class="md:col-span-5 flex flex-col gap-2">
                    <div class="flex items-center gap-2">
                        <x-icon name="logo" class="w-5 h-5 text-primary-container" />
                        <span class="font-headline text-title-lg text-surface">STIKes Banua Sehat</span>
                    </div>
                    <p class="font-body text-body-md text-surface-container-high max-w-sm">
                        {{ $layoutSettings['address'] ?? 'Jl. A. Yani Km 32, Loktabat Selatan, Kota Banjarbaru, Kalimantan Selatan 70712' }}
                    </p>
                    <p class="font-body text-body-sm text-surface-container flex flex-wrap items-center gap-x-2 gap-y-1">
                        <span class="inline-flex items-center gap-1"><x-icon name="mail" class="w-4 h-4" /> {{ $layoutSettings['email'] ?? 'info@stikesbanuasehat.ac.id' }}</span>
                        <span aria-hidden="true">•</span>
                        <span class="inline-flex items-center gap-1"><x-icon name="phone" class="w-4 h-4" /> {{ $layoutSettings['phone'] ?? '(0511) 477-2890' }}</span>
                    </p>
                </div>

                <div class="md:col-span-3 flex flex-col gap-2">
                    <h2 class="font-headline text-title-md text-surface">Tautan Portal</h2>
                    <a href="{{ route('home') }}" class="font-body text-body-md text-surface-container hover:text-surface transition-colors duration-150">Beranda</a>
                    <a href="{{ route('posts.index') }}" class="font-body text-body-md text-surface-container hover:text-surface transition-colors duration-150">Berita</a>
                    <a href="{{ route('announcements.index') }}" class="font-body text-body-md text-surface-container hover:text-surface transition-colors duration-150">Pengumuman</a>
                    <a href="{{ route('practice-sites.index') }}" class="font-body text-body-md text-surface-container hover:text-surface transition-colors duration-150">Lahan Praktik Klinik</a>
                </div>

                <div class="md:col-span-4 flex flex-col gap-2">
                    <h2 class="font-headline text-title-md text-surface">Program Studi</h2>
                    @foreach ($layoutPrograms as $program)
                        <a href="{{ route('study-programs.show', $program->slug) }}" class="font-body text-body-md text-surface-container hover:text-surface transition-colors duration-150">
                            {{ $program->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-4 md:px-8 mt-8 pt-5 border-t border-secondary flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <span class="font-body text-body-sm text-surface-container">© 2026 STIKes Banua Sehat. Institusi Fiktif untuk Simulasi Portal Akademik.</span>
                <span class="font-mono text-label-sm text-primary-container">Portal Akademik &amp; Klinik v1.0</span>
            </div>
        </footer>
    </div>
</body>
</html>
