@extends('layouts.admin', ['title' => $facility->exists ? 'Ubah Fasilitas' : 'Tambah Fasilitas'])

@section('subtitle', 'Lengkapi nama, deskripsi, dan gambar fasilitas.')

@section('actions')
    <a href="{{ route('admin.facilities.index') }}" class="btn-secondary">
        <x-icon name="arrow-left" class="w-4 h-4" />
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form method="POST" action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}" enctype="multipart/form-data" class="admin-card p-4 sm:p-6 lg:p-8 flex flex-col gap-5 max-w-3xl">
        @csrf
        @if ($facility->exists)
            @method('PUT')
        @endif

        <label class="flex flex-col gap-1.5" for="name">
            <span class="form-label">Nama Fasilitas</span>
            <input id="name" type="text" name="name" value="{{ old('name', $facility->name) }}" required class="form-input @error('name') border-error @enderror" placeholder="Contoh: Lab Mini Hospital">
            @error('name') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-1.5" for="description">
            <span class="form-label">Deskripsi</span>
            <textarea id="description" name="description" rows="4" required class="form-input @error('description') border-error @enderror" placeholder="Deskripsi fasilitas">{{ old('description', $facility->description) }}</textarea>
            @error('description') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
        </label>

        <div class="flex flex-col gap-2">
            <span class="form-label">Gambar <span class="text-outline font-normal">(JPG, PNG, WEBP, maks. 2 MB)</span></span>
            @if ($facility->image)
                <div class="w-full max-w-sm rounded-[8px] overflow-hidden border border-outline-variant">
                    <x-placeholder :variant="$facility->imageVariant()" :path="$facility->image" :alt="'Gambar '.$facility->name" class="w-full h-40" />
                </div>
            @endif
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-input">
            @error('image') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
        </div>

        <div class="pt-4 border-t border-outline-variant flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2">
            <a href="{{ route('admin.facilities.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary px-6">Simpan Fasilitas</button>
        </div>
    </form>
@endsection
