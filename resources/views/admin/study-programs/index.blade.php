@extends('layouts.admin', ['title' => 'Kelola Program Studi'])

@section('subtitle', 'Tambah, ubah, atau hapus data program studi.')

@section('actions')
    <a href="{{ route('admin.study-programs.create') }}" class="btn-primary">
        <x-icon name="plus" class="w-4 h-4" />
        <span>Tambah Program Studi</span>
    </a>
@endsection

@section('content')
    <div class="admin-card overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="admin-table min-w-[680px]">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr>
                        <th>Nama Program Studi</th>
                        <th>Jenjang</th>
                        <th>Akreditasi</th>
                        <th class="text-right">Lahan Praktik</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($programs as $program)
                        <tr class="hover:bg-surface-container-low/60">
                            <td>
                                <div class="font-medium text-on-surface">{{ $program->name }}</div>
                                <div class="font-mono text-label-sm text-outline">{{ $program->slug }}</div>
                            </td>
                            <td class="text-on-surface-variant">{{ $program->level }}</td>
                            <td><x-badge :tone="$program->accreditation_tone ?: 'primary'">{{ $program->accreditation ?: 'Terakreditasi' }}</x-badge></td>
                            <td class="text-right tabular-nums">{{ $program->practice_sites_count }}</td>
                            <td class="text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.study-programs.edit', $program) }}" class="btn-edit">
                                        <x-icon name="pencil" class="w-4 h-4" />
                                        <span>Ubah</span>
                                    </a>
                                    <x-delete-form :action="route('admin.study-programs.destroy', $program)" :name="$program->name" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-on-surface-variant py-10">Belum ada program studi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-pagination :paginator="$programs" label="program studi" />
@endsection
