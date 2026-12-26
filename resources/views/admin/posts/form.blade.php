@extends('layouts.admin', ['title' => $post->exists ? 'Ubah Konten' : 'Tambah Konten'])

@section('subtitle', 'Lengkapi judul, jenis, isi, dan gambar konten portal.')

@section('actions')
    <a href="{{ route('admin.posts.index', ['type' => $post->type]) }}" class="btn-secondary">
        <x-icon name="arrow-left" class="w-4 h-4" />
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form method="POST" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" enctype="multipart/form-data" class="admin-card p-4 sm:p-6 lg:p-8 flex flex-col gap-5 max-w-4xl">
        @csrf
        @if ($post->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <label class="flex flex-col gap-1.5 md:col-span-2" for="title">
                <span class="form-label">Judul</span>
                <input id="title" type="text" name="title" value="{{ old('title', $post->title) }}" required class="form-input @error('title') border-error @enderror" placeholder="Masukkan judul konten">
                @error('title') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5" for="type">
                <span class="form-label">Jenis Konten</span>
                <select id="type" name="type" required class="form-input @error('type') border-error @enderror">
                    <option value="berita" @selected(old('type', $post->type) === 'berita')>Berita</option>
                    <option value="pengumuman" @selected(old('type', $post->type) === 'pengumuman')>Pengumuman</option>
                </select>
                @error('type') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5" for="category">
                <span class="form-label">Kategori <span class="text-outline font-normal">(opsional)</span></span>
                <input id="category" type="text" name="category" value="{{ old('category', $post->category) }}" class="form-input" placeholder="Contoh: Akademik">
                @error('category') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5" for="author">
                <span class="form-label">Penulis <span class="text-outline font-normal">(opsional)</span></span>
                <input id="author" type="text" name="author" value="{{ old('author', $post->author) }}" class="form-input" placeholder="Nama penulis atau unit">
                @error('author') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5" for="published_at">
                <span class="form-label">Tanggal Terbit</span>
                <input id="published_at" type="date" name="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d')) }}" class="form-input">
                @error('published_at') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5 md:col-span-2" for="content">
                <span class="form-label">Isi Konten</span>
                <textarea id="content" name="content" rows="10" required class="form-input @error('content') border-error @enderror" placeholder="Tulis isi berita atau pengumuman. Pisahkan antarparagraf dengan baris baru.">{{ old('content', $post->content) }}</textarea>
                @error('content') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <div class="flex flex-col gap-2 md:col-span-2">
                <span class="form-label">Gambar <span class="text-outline font-normal">(JPG, PNG, WEBP, maks. 2 MB)</span></span>
                @if ($post->image)
                    <div class="w-full max-w-sm rounded-[8px] overflow-hidden border border-outline-variant">
                        <x-placeholder variant="campus" :path="$post->image" :alt="'Gambar '.$post->title" class="w-full h-40" />
                    </div>
                @endif
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-input">
                @error('image') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="pt-4 border-t border-outline-variant flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2">
            <a href="{{ route('admin.posts.index', ['type' => $post->type]) }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary px-6">Simpan Konten</button>
        </div>
    </form>
@endsection
