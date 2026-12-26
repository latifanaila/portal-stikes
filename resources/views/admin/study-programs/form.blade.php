@extends('layouts.admin', ['title' => $program->exists ? 'Ubah Program Studi' : 'Tambah Program Studi'])

@section('subtitle', 'Lengkapi identitas, akreditasi, dan deskripsi program studi.')

@section('actions')
    <a href="{{ route('admin.study-programs.index') }}" class="btn-secondary">
        <x-icon name="arrow-left" class="w-4 h-4" />
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form method="POST" action="{{ $program->exists ? route('admin.study-programs.update', $program) : route('admin.study-programs.store') }}" class="admin-card p-4 sm:p-6 lg:p-8 flex flex-col gap-5 max-w-4xl">
        @csrf
        @if ($program->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <label class="flex flex-col gap-1.5 md:col-span-2" for="name">
                <span class="form-label">Nama Program Studi</span>
                <input id="name" type="text" name="name" value="{{ old('name', $program->name) }}" required class="form-input @error('name') border-error @enderror" placeholder="Contoh: S1 Keperawatan">
                @error('name') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5" for="level">
                <span class="form-label">Jenjang</span>
                <input id="level" type="text" name="level" value="{{ old('level', $program->level) }}" required class="form-input @error('level') border-error @enderror" placeholder="Contoh: Sarjana (S1)">
                @error('level') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5" for="degree">
                <span class="form-label">Gelar <span class="text-outline font-normal">(opsional)</span></span>
                <input id="degree" type="text" name="degree" value="{{ old('degree', $program->degree) }}" class="form-input" placeholder="Contoh: S.Kep">
            </label>

            <label class="flex flex-col gap-1.5" for="duration">
                <span class="form-label">Masa Studi <span class="text-outline font-normal">(opsional)</span></span>
                <input id="duration" type="text" name="duration" value="{{ old('duration', $program->duration) }}" class="form-input" placeholder="Contoh: 8 Semester">
            </label>

            <label class="flex flex-col gap-1.5" for="accreditation">
                <span class="form-label">Akreditasi <span class="text-outline font-normal">(opsional)</span></span>
                <input id="accreditation" type="text" name="accreditation" value="{{ old('accreditation', $program->accreditation) }}" class="form-input" placeholder="Contoh: Akreditasi Baik Sekali">
            </label>

            <label class="flex flex-col gap-1.5" for="icon">
                <span class="form-label">Ikon</span>
                <select id="icon" name="icon" class="form-input">
                    @foreach (['activity' => 'Aktivitas / Keperawatan', 'heart' => 'Hati / Kebidanan', 'pill' => 'Obat / Farmasi'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('icon', $program->icon ?: 'activity') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-1.5" for="accreditation_tone">
                <span class="form-label">Warna Lencana Akreditasi</span>
                <select id="accreditation_tone" name="accreditation_tone" class="form-input">
                    @foreach (['primary' => 'Teal', 'tertiary' => 'Oranye', 'secondary' => 'Abu-abu', 'success' => 'Hijau'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('accreditation_tone', $program->accreditation_tone ?: 'primary') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-1.5" for="tone">
                <span class="form-label">Warna Aksen Kartu</span>
                <select id="tone" name="tone" class="form-input">
                    <option value="primary" @selected(old('tone', $program->tone ?: 'primary') === 'primary')>Teal</option>
                    <option value="tertiary" @selected(old('tone', $program->tone ?: 'primary') === 'tertiary')>Oranye</option>
                </select>
            </label>

            <label class="flex flex-col gap-1.5 md:col-span-2" for="description">
                <span class="form-label">Deskripsi Singkat</span>
                <textarea id="description" name="description" rows="3" required class="form-input @error('description') border-error @enderror" placeholder="Deskripsi singkat program studi">{{ old('description', $program->description) }}</textarea>
                @error('description') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5 md:col-span-2" for="overview">
                <span class="form-label">Profil Program Studi <span class="text-outline font-normal">(satu paragraf per baris, opsional)</span></span>
                <textarea id="overview" name="overview" rows="5" class="form-input">{{ old('overview', implode("\n", $program->overview ?? [])) }}</textarea>
            </label>

            <label class="flex flex-col gap-1.5 md:col-span-2" for="highlights">
                <span class="form-label">Fokus Pembelajaran <span class="text-outline font-normal">(satu poin per baris, opsional)</span></span>
                <textarea id="highlights" name="highlights" rows="4" class="form-input">{{ old('highlights', implode("\n", $program->highlights ?? [])) }}</textarea>
            </label>
        </div>

        <div class="pt-4 border-t border-outline-variant flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2">
            <a href="{{ route('admin.study-programs.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary px-6">Simpan Program Studi</button>
        </div>
    </form>
@endsection
