@extends('layouts.admin', ['title' => 'Kelola Lahan Praktik'])

@section('subtitle', 'Tambah, ubah, atau hapus data rumah sakit, puskesmas, klinik, dan apotek mitra.')

@section('actions')
    <a href="{{ route('admin.practice-sites.create') }}" class="btn-primary">
        <x-icon name="plus" class="w-4 h-4" />
        <span>Tambah Lahan</span>
    </a>
@endsection

@section('content')
    <div class="admin-card overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="admin-table min-w-[920px]">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr>
                        <th>Nama Lahan Praktik</th>
                        <th>Jenis</th>
                        <th>Kota</th>
                        <th>Program Studi</th>
                        <th class="text-right">Kapasitas</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($sites as $site)
                        <tr class="hover:bg-surface-container-low/60">
                            <td class="min-w-[200px]">
                                <div class="font-medium text-on-surface">{{ $site->name }}</div>
                                <div class="font-mono text-label-sm text-outline">{{ $site->code ?: '-' }}</div>
                            </td>
                            <td><x-badge :tone="$site->typeTone()">{{ $site->type }}</x-badge></td>
                            <td class="text-on-surface-variant">{{ $site->city }}</td>
                            <td class="font-body text-body-sm text-on-surface-variant max-w-xs">{{ $site->studyPrograms->pluck('name')->implode(', ') ?: '-' }}</td>
                            <td class="text-right tabular-nums">{{ $site->capacity }}</td>
                            <td>
                                <x-badge :tone="$site->is_active ? 'success' : 'error'">{{ $site->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                            </td>
                            <td class="text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.practice-sites.edit', $site) }}" class="btn-edit">
                                        <x-icon name="pencil" class="w-4 h-4" />
                                        <span>Ubah</span>
                                    </a>
                                    <x-delete-form :action="route('admin.practice-sites.destroy', $site)" :name="$site->name" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-on-surface-variant py-10">Belum ada lahan praktik.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-pagination :paginator="$sites" label="lahan praktik" />
@endsection
