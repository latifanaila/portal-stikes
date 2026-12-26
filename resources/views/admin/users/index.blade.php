@extends('layouts.admin', ['title' => 'Manajemen Pengguna'])

@section('subtitle', 'Kelola akun admin dan editor portal.')

@section('actions')
    <a href="{{ route('admin.users.create') }}" class="btn-primary">
        <x-icon name="plus" class="w-4 h-4" />
        <span>Tambah Pengguna</span>
    </a>
@endsection

@section('content')
    <div class="admin-card overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="admin-table min-w-[620px]">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($users as $user)
                        <tr class="hover:bg-surface-container-low/60">
                            <td class="font-medium">{{ $user->name }}</td>
                            <td class="text-on-surface-variant">{{ $user->email }}</td>
                            <td>
                                <x-badge :tone="$user->role === 'admin' ? 'primary' : 'tertiary'">{{ ucfirst($user->role) }}</x-badge>
                            </td>
                            <td class="text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn-edit">
                                        <x-icon name="pencil" class="w-4 h-4" />
                                        <span>Ubah</span>
                                    </a>
                                    @if (! auth()->user()->is($user))
                                        <x-delete-form :action="route('admin.users.destroy', $user)" :name="$user->name" />
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-on-surface-variant py-10">Belum ada pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-pagination :paginator="$users" label="pengguna" />
@endsection
