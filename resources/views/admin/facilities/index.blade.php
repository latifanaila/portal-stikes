@extends('layouts.admin', ['title' => 'Kelola Fasilitas'])

@section('subtitle', 'Tambah, ubah, atau hapus fasilitas penunjang pembelajaran.')

@section('actions')
    <a href="{{ route('admin.facilities.create') }}" class="btn-primary">
        <x-icon name="plus" class="w-4 h-4" />
        <span>Tambah Fasilitas</span>
    </a>
@endsection

@section('content')
    <div class="admin-card overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="admin-table min-w-[680px]">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Fasilitas</th>
                        <th>Deskripsi</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($facilities as $facility)
                        <tr class="hover:bg-surface-container-low/60">
                            <td class="w-28">
                                <div class="w-24 h-16 rounded-[8px] overflow-hidden border border-outline-variant">
                                    <x-placeholder :variant="$facility->imageVariant()" :path="$facility->image" :alt="'Ilustrasi '.$facility->name" class="w-full h-full" />
                                </div>
                            </td>
                            <td class="font-medium min-w-[180px]">{{ $facility->name }}</td>
                            <td class="text-on-surface-variant min-w-[240px] max-w-md">{{ \Illuminate\Support\Str::limit($facility->description, 140) }}</td>
                            <td class="text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.facilities.edit', $facility) }}" class="btn-edit">
                                        <x-icon name="pencil" class="w-4 h-4" />
                                        <span>Ubah</span>
                                    </a>
                                    <x-delete-form :action="route('admin.facilities.destroy', $facility)" :name="$facility->name" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-on-surface-variant py-10">Belum ada fasilitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-pagination :paginator="$facilities" label="fasilitas" />
@endsection
