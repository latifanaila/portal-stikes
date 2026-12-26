@extends('layouts.admin', ['title' => 'Dashboard Admin'])

@section('subtitle', 'Ringkasan data lahan praktik klinik dan publikasi portal kampus.')

@section('actions')
    @if (auth()->user()->isAdmin())
        <a href="{{ route('admin.practice-sites.create') }}" class="btn-primary">
            <x-icon name="plus" class="w-4 h-4" />
            <span>Tambah Lahan Praktik</span>
        </a>
    @else
        <a href="{{ route('admin.posts.create', ['type' => 'berita']) }}" class="btn-primary">
            <x-icon name="plus" class="w-4 h-4" />
            <span>Tambah Berita</span>
        </a>
    @endif
@endsection

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-5 items-stretch">
        <article class="admin-card p-5 flex flex-col justify-between gap-2">
            <div class="flex items-center justify-between gap-2">
                <span class="font-label text-label-md text-on-surface-variant">Total Lahan Praktik</span>
                <x-icon name="hospital" class="w-5 h-5 text-primary" />
            </div>
            <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $stats['practice_sites'] }}</p>
            <span class="font-body text-body-sm text-on-surface-variant">Tersebar di {{ $stats['study_programs'] }} program studi</span>
        </article>

        <article class="admin-card p-5 flex flex-col justify-between gap-2">
            <div class="flex items-center justify-between gap-2">
                <span class="font-label text-label-md text-on-surface-variant">Total Kapasitas Mahasiswa</span>
                <x-icon name="users" class="w-5 h-5 text-primary" />
            </div>
            <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $stats['capacity'] }}</p>
            <span class="font-body text-body-sm text-on-surface-variant">Akumulasi kuota lahan praktik</span>
        </article>

        <article class="admin-card p-5 flex flex-col justify-between gap-2">
            <div class="flex items-center justify-between gap-2">
                <span class="font-label text-label-md text-on-surface-variant">Berita Terpublikasi</span>
                <x-icon name="newspaper" class="w-5 h-5 text-tertiary" />
            </div>
            <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $stats['berita'] }}</p>
            <span class="font-body text-body-sm text-on-surface-variant">Total berita di portal</span>
        </article>

        <article class="admin-card p-5 flex flex-col justify-between gap-2">
            <div class="flex items-center justify-between gap-2">
                <span class="font-label text-label-md text-on-surface-variant">Pengumuman Aktif</span>
                <x-icon name="megaphone" class="w-5 h-5 text-tertiary" />
            </div>
            <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $stats['pengumuman'] }}</p>
            <span class="font-body text-body-sm text-on-surface-variant">Tampil di halaman portal</span>
        </article>
    </div>

    @if (auth()->user()->isAdmin())
        <section class="admin-card p-4 sm:p-6 flex flex-col gap-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-headline text-title-lg text-on-surface">Lahan Praktik Terbaru Diperbarui</h2>
                <a href="{{ route('admin.practice-sites.index') }}" class="font-label text-label-md text-primary hover:underline">Kelola Semua Lahan</a>
            </div>

            <div class="w-full overflow-x-auto">
                <table class="admin-table min-w-[560px]">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th>Nama Lahan</th>
                            <th>Jenis</th>
                            <th>Kota</th>
                            <th class="text-right">Kapasitas</th>
                            <th class="text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($latestPracticeSites as $site)
                            <tr>
                                <td class="font-medium">{{ $site->name }}</td>
                                <td class="text-on-surface-variant">{{ $site->type }}</td>
                                <td class="text-on-surface-variant">{{ $site->city }}</td>
                                <td class="text-right tabular-nums">{{ $site->capacity }}</td>
                                <td class="text-right">
                                    <x-badge :tone="$site->is_active ? 'success' : 'error'">{{ $site->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-on-surface-variant py-8">Belum ada data lahan praktik.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @else
        <section class="admin-card p-4 sm:p-6 flex flex-col gap-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-headline text-title-lg text-on-surface">Konten Terbaru</h2>
                <a href="{{ route('admin.posts.index', ['type' => 'berita']) }}" class="font-label text-label-md text-primary hover:underline">Kelola Konten</a>
            </div>

            <div class="w-full overflow-x-auto">
                <table class="admin-table min-w-[520px]">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th>Judul</th>
                            <th>Jenis</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($latestPosts as $post)
                            <tr>
                                <td class="font-medium">{{ $post->title }}</td>
                                <td class="text-on-surface-variant">{{ ucfirst($post->type) }}</td>
                                <td class="font-mono text-label-sm text-outline tabular-nums">{{ $post->published_at?->format('d/m/Y') ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-on-surface-variant py-8">Belum ada konten.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif
@endsection
