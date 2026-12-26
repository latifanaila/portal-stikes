@extends('layouts.admin', ['title' => $site->exists ? 'Ubah Lahan Praktik' : 'Tambah Lahan Praktik'])

@section('subtitle', 'Lengkapi informasi fasilitas kesehatan mitra dan kuota mahasiswa.')

@section('actions')
    <a href="{{ route('admin.practice-sites.index') }}" class="btn-secondary">
        <x-icon name="arrow-left" class="w-4 h-4" />
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    @php
        $checkedPrograms = array_map('intval', old('study_program_ids', $selectedProgramIds));
    @endphp

    <form method="POST" action="{{ $site->exists ? route('admin.practice-sites.update', $site) : route('admin.practice-sites.store') }}" enctype="multipart/form-data" class="admin-card p-4 sm:p-6 lg:p-8 flex flex-col gap-5 max-w-4xl">
        @csrf
        @if ($site->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <label class="flex flex-col gap-1.5 md:col-span-2" for="name">
                <span class="form-label">Nama Lahan Praktik</span>
                <input id="name" type="text" name="name" value="{{ old('name', $site->name) }}" required class="form-input @error('name') border-error @enderror" placeholder="Masukkan nama instansi">
                @error('name') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5" for="code">
                <span class="form-label">Kode Lahan <span class="text-outline font-normal">(opsional)</span></span>
                <input id="code" type="text" name="code" value="{{ old('code', $site->code) }}" class="form-input" placeholder="Contoh: LP-RS-011">
            </label>

            <label class="flex flex-col gap-1.5" for="type">
                <span class="form-label">Jenis Fasilitas</span>
                <select id="type" name="type" required class="form-input @error('type') border-error @enderror">
                    @foreach (['Rumah Sakit', 'Puskesmas', 'Klinik', 'Apotek'] as $type)
                        <option value="{{ $type }}" @selected(old('type', $site->type) === $type)>{{ $type }}</option>
                    @endforeach
                </select>
                @error('type') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5" for="city">
                <span class="form-label">Kota / Kabupaten</span>
                <input id="city" type="text" name="city" value="{{ old('city', $site->city) }}" required class="form-input @error('city') border-error @enderror" placeholder="Contoh: Kota Banjarbaru">
                @error('city') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5" for="supervisor">
                <span class="form-label">Pembimbing Klinik (CI)</span>
                <input id="supervisor" type="text" name="supervisor" value="{{ old('supervisor', $site->supervisor) }}" required class="form-input @error('supervisor') border-error @enderror" placeholder="Nama pembimbing klinik">
                @error('supervisor') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5" for="capacity">
                <span class="form-label">Kapasitas Mahasiswa</span>
                <input id="capacity" type="number" name="capacity" min="1" value="{{ old('capacity', $site->capacity) }}" required class="form-input tabular-nums @error('capacity') border-error @enderror" placeholder="Jumlah kuota">
                @error('capacity') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <div class="flex flex-col gap-1.5 md:col-span-2">
                <span class="form-label">Program Studi Terkait</span>
                <div class="flex flex-wrap gap-x-6 gap-y-2 pt-1">
                    @foreach ($studyPrograms as $program)
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="study_program_ids[]" value="{{ $program->id }}" @checked(in_array($program->id, $checkedPrograms, true)) class="rounded border-outline-variant text-primary focus:ring-primary">
                            <span class="font-body text-body-md text-on-surface">{{ $program->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('study_program_ids') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                @error('study_program_ids.*') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </div>

            <label class="flex flex-col gap-1.5 md:col-span-2" for="address">
                <span class="form-label">Alamat Lengkap</span>
                <textarea id="address" name="address" rows="2" required class="form-input @error('address') border-error @enderror" placeholder="Alamat lengkap lahan praktik">{{ old('address', $site->address) }}</textarea>
                @error('address') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5 md:col-span-2" for="description">
                <span class="form-label">Deskripsi Lahan Praktik</span>
                <textarea id="description" name="description" rows="4" required class="form-input @error('description') border-error @enderror" placeholder="Deskripsi layanan dan pengalaman praktik">{{ old('description', $site->description) }}</textarea>
                @error('description') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <div class="flex flex-col gap-2 md:col-span-2">
                <span class="form-label">Gambar <span class="text-outline font-normal">(JPG, PNG, WEBP, maks. 2 MB)</span></span>
                @if ($site->image)
                    <div class="w-full max-w-sm rounded-[8px] overflow-hidden border border-outline-variant">
                        <x-placeholder :variant="$site->imageVariant()" :path="$site->image" :alt="'Gambar '.$site->name" class="w-full h-40" />
                    </div>
                @endif
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-input">
                @error('image') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-2 flex flex-col gap-2">
                <span class="form-label">Status Publikasi</span>
                <input type="hidden" name="is_active" value="0">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $site->is_active)) class="rounded border-outline-variant text-primary focus:ring-primary">
                    <span class="font-body text-body-md text-on-surface">Aktif dan tampil di halaman publik</span>
                </label>
            </div>
        </div>

        <div class="pt-4 border-t border-outline-variant flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2">
            <a href="{{ route('admin.practice-sites.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary px-6">Simpan Lahan Praktik</button>
        </div>
    </form>
@endsection
