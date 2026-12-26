@extends('layouts.admin', ['title' => $type === 'pengumuman' ? 'Kelola Pengumuman' : ($type === 'berita' ? 'Kelola Berita' : 'Kelola Konten')])

@section('subtitle', 'Tambah, ubah, atau hapus berita dan pengumuman portal kampus.')

@section('actions')
    <a href="{{ route('admin.posts.create', ['type' => $type ?: 'berita']) }}" class="btn-primary">
        <x-icon name="plus" class="w-4 h-4" />
        <span>Tambah {{ $type === 'pengumuman' ? 'Pengumuman' : 'Berita' }}</span>
    </a>
@endsection

@section('content')
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.posts.index') }}" class="px-4 py-2 rounded-full font-label text-label-md {{ $type === null ? 'bg-primary text-on-primary' : 'bg-surface border border-outline-variant text-on-surface-variant hover:border-primary' }}">Semua</a>
        <a href="{{ route('admin.posts.index', ['type' => 'berita']) }}" class="px-4 py-2 rounded-full font-label text-label-md {{ $type === 'berita' ? 'bg-primary text-on-primary' : 'bg-surface border border-outline-variant text-on-surface-variant hover:border-primary' }}">Berita</a>
        <a href="{{ route('admin.posts.index', ['type' => 'pengumuman']) }}" class="px-4 py-2 rounded-full font-label text-label-md {{ $type === 'pengumuman' ? 'bg-primary text-on-primary' : 'bg-surface border border-outline-variant text-on-surface-variant hover:border-primary' }}">Pengumuman</a>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="admin-table min-w-[760px]">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr>
                        <th>Judul</th>
                        <th>Jenis</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Penulis</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($posts as $post)
                        <tr class="hover:bg-surface-container-low/60">
                            <td class="min-w-[220px] max-w-md">
                                <div class="font-medium text-on-surface">{{ $post->title }}</div>
                                <div class="font-mono text-label-sm text-outline break-all">{{ $post->slug }}</div>
                            </td>
                            <td>
                                <x-badge :tone="$post->type === 'pengumuman' ? 'tertiary' : 'primary'">{{ ucfirst($post->type) }}</x-badge>
                            </td>
                            <td class="text-on-surface-variant">{{ $post->category ?: '-' }}</td>
                            <td class="font-mono text-label-sm text-outline tabular-nums whitespace-nowrap">{{ $post->published_at?->format('d/m/Y') ?? '-' }}</td>
                            <td class="text-on-surface-variant">{{ $post->author ?: ($post->user?->name ?? '-') }}</td>
                            <td class="text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="btn-edit">
                                        <x-icon name="pencil" class="w-4 h-4" />
                                        <span>Ubah</span>
                                    </a>
                                    <x-delete-form :action="route('admin.posts.destroy', $post)" :name="$post->title" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-on-surface-variant py-10">Belum ada konten yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-pagination :paginator="$posts" label="konten" />
@endsection
