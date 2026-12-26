<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Admin') — STIKes Banua Sehat</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-surface font-body antialiased" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    <a href="#konten-admin" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[70] focus:rounded-[8px] focus:bg-primary focus:px-4 focus:py-2 focus:font-label focus:text-label-lg focus:text-on-primary">
        Langsung ke konten utama
    </a>

    <div class="min-h-screen lg:flex">
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-on-surface/50 lg:hidden" aria-hidden="true"></div>

        <aside class="fixed inset-y-0 left-0 z-50 w-64 max-w-[85vw] bg-surface border-r border-outline-variant flex flex-col justify-between gap-6 p-5 sm:p-6 overflow-y-auto transition-transform duration-200 lg:static lg:translate-x-0 lg:shrink-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               aria-label="Navigasi Admin">
            <div class="flex flex-col gap-8">
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 min-w-0">
                        <span class="w-10 h-10 shrink-0 rounded-md bg-primary text-on-primary flex items-center justify-center">
                            <x-icon name="logo" class="w-5 h-5" />
                        </span>
                        <span class="flex flex-col min-w-0">
                            <span class="font-headline text-title-md text-on-surface truncate">STIKes Banua Sehat</span>
                            <span class="font-body text-body-sm text-on-surface-variant">Panel Admin</span>
                        </span>
                    </a>
                    <button type="button" @click="sidebarOpen = false" class="lg:hidden w-9 h-9 rounded-[8px] bg-surface-container-low text-on-surface flex items-center justify-center" aria-label="Tutup menu admin">
                        <x-icon name="x" class="w-5 h-5" />
                    </button>
                </div>

                <nav class="flex flex-col gap-1" aria-label="Menu Admin">
                    @php
                        $navBase = 'flex items-center gap-2 px-3 py-2.5 rounded-[8px] font-label text-label-lg transition-colors duration-150';
                        $navActive = 'bg-primary-container text-on-primary-container';
                        $navIdle = 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface';
                    @endphp

                    <a href="{{ route('admin.dashboard') }}" class="{{ $navBase }} {{ request()->routeIs('admin.dashboard') ? $navActive : $navIdle }}">
                        <x-icon name="dashboard" class="w-5 h-5" />
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.posts.index', ['type' => 'berita']) }}"
                       class="{{ $navBase }} {{ request()->routeIs('admin.posts.*') && request()->query('type') !== 'pengumuman' ? $navActive : $navIdle }}">
                        <x-icon name="newspaper" class="w-5 h-5" />
                        <span>Kelola Berita</span>
                    </a>

                    <a href="{{ route('admin.posts.index', ['type' => 'pengumuman']) }}"
                       class="{{ $navBase }} {{ request()->routeIs('admin.posts.*') && request()->query('type') === 'pengumuman' ? $navActive : $navIdle }}">
                        <x-icon name="megaphone" class="w-5 h-5" />
                        <span>Pengumuman</span>
                    </a>

                    @if (auth()->user()?->isAdmin())
                        <a href="{{ route('admin.practice-sites.index') }}" class="{{ $navBase }} {{ request()->routeIs('admin.practice-sites.*') ? $navActive : $navIdle }}">
                            <x-icon name="apartment" class="w-5 h-5" />
                            <span>Lahan Praktik</span>
                        </a>
                        <a href="{{ route('admin.study-programs.index') }}" class="{{ $navBase }} {{ request()->routeIs('admin.study-programs.*') ? $navActive : $navIdle }}">
                            <x-icon name="cap" class="w-5 h-5" />
                            <span>Program Studi</span>
                        </a>
                        <a href="{{ route('admin.facilities.index') }}" class="{{ $navBase }} {{ request()->routeIs('admin.facilities.*') ? $navActive : $navIdle }}">
                            <x-icon name="hospital" class="w-5 h-5" />
                            <span>Fasilitas</span>
                        </a>
                        <a href="{{ route('admin.settings.edit') }}" class="{{ $navBase }} {{ request()->routeIs('admin.settings.*') ? $navActive : $navIdle }}">
                            <x-icon name="settings" class="w-5 h-5" />
                            <span>Pengaturan</span>
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="{{ $navBase }} {{ request()->routeIs('admin.users.*') ? $navActive : $navIdle }}">
                            <x-icon name="users" class="w-5 h-5" />
                            <span>Pengguna</span>
                        </a>
                    @endif
                </nav>
            </div>

            <div class="pt-4 border-t border-outline-variant flex flex-col gap-3">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="w-9 h-9 shrink-0 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-label text-label-md">
                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name ?? 'AD', 0, 2)) }}
                    </span>
                    <span class="flex flex-col min-w-0">
                        <span class="font-label text-label-md text-on-surface truncate">{{ auth()->user()->name }}</span>
                        <span class="font-body text-body-sm text-on-surface-variant truncate">{{ auth()->user()->email }}</span>
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-[8px] text-error hover:bg-error-container font-label text-label-md transition-colors duration-150">
                        <x-icon name="logout" class="w-4 h-4" />
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="bg-surface border-b border-outline-variant min-h-20 px-4 sm:px-8 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-start gap-3 min-w-0">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden w-10 h-10 shrink-0 rounded-[8px] bg-surface-container-low text-on-surface hover:bg-surface-container flex items-center justify-center transition-colors duration-150" aria-label="Buka menu admin">
                        <x-icon name="menu" class="w-5 h-5" />
                    </button>
                    <div class="min-w-0">
                        <h1 class="font-headline text-headline-sm sm:text-headline-md text-on-surface break-words">@yield('title', 'Dashboard Admin')</h1>
                        <p class="font-body text-body-sm text-on-surface-variant">@yield('subtitle', 'Ringkasan data dan publikasi portal kampus.')</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @yield('actions')
                </div>
            </header>

            <main id="konten-admin" class="flex-1 p-4 sm:p-6 lg:p-8 flex flex-col gap-5 sm:gap-6 min-w-0">
                @if (session('status'))
                    <div class="rounded-[8px] border border-success-container bg-success-container text-on-success-container px-4 py-3 font-body text-body-md flex items-start gap-2" role="status">
                        <x-icon name="check-circle" class="w-5 h-5 shrink-0 mt-0.5" />
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="rounded-[8px] border border-error-container bg-error-container text-on-error-container px-4 py-3 font-body text-body-md flex items-start gap-2" role="alert">
                        <x-icon name="alert" class="w-5 h-5 shrink-0 mt-0.5" />
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
