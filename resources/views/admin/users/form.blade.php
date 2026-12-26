@extends('layouts.admin', ['title' => $user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna'])

@section('subtitle', 'Atur identitas, peran, dan kata sandi akun panel admin.')

@section('actions')
    <a href="{{ route('admin.users.index') }}" class="btn-secondary">
        <x-icon name="arrow-left" class="w-4 h-4" />
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="admin-card p-4 sm:p-6 lg:p-8 flex flex-col gap-5 max-w-3xl">
        @csrf
        @if ($user->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <label class="flex flex-col gap-1.5 md:col-span-2" for="name">
                <span class="form-label">Nama Lengkap</span>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-input @error('name') border-error @enderror" placeholder="Nama pengguna">
                @error('name') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5" for="email">
                <span class="form-label">Email</span>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-input @error('email') border-error @enderror" placeholder="nama@stikes.test">
                @error('email') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5" for="role">
                <span class="form-label">Peran</span>
                <select id="role" name="role" required class="form-input @error('role') border-error @enderror">
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin — semua modul</option>
                    <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor — berita dan pengumuman</option>
                </select>
                @error('role') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5 md:col-span-2" for="password">
                <span class="form-label">Kata Sandi @if ($user->exists)<span class="text-outline font-normal">(kosongkan bila tidak diubah)</span>@endif</span>
                <input id="password" type="password" name="password" @required(! $user->exists) autocomplete="new-password" class="form-input @error('password') border-error @enderror" placeholder="Minimal 8 karakter">
                @error('password') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>
        </div>

        <div class="pt-4 border-t border-outline-variant flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2">
            <a href="{{ route('admin.users.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary px-6">Simpan Pengguna</button>
        </div>
    </form>
@endsection
