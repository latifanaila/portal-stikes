@extends('layouts.admin', ['title' => 'Pengaturan Sambutan & Visi-Misi'])

@section('subtitle', 'Perbarui teks sambutan ketua, visi, dan misi institusi pada beranda.')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" class="admin-card p-4 sm:p-6 lg:p-8 flex flex-col gap-6 max-w-4xl">
        @csrf
        @method('PUT')

        <section class="flex flex-col gap-4">
            <h2 class="font-headline text-title-lg text-on-surface">Sambutan Ketua</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <label class="flex flex-col gap-1.5" for="chair_name">
                    <span class="form-label">Nama Ketua</span>
                    <input id="chair_name" type="text" name="chair_name" value="{{ old('chair_name', $settings['chair_name'] ?? '') }}" required class="form-input @error('chair_name') border-error @enderror">
                    @error('chair_name') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5" for="chair_role">
                    <span class="form-label">Jabatan</span>
                    <input id="chair_role" type="text" name="chair_role" value="{{ old('chair_role', $settings['chair_role'] ?? '') }}" required class="form-input @error('chair_role') border-error @enderror">
                    @error('chair_role') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5" for="chair_period">
                    <span class="form-label">Periode</span>
                    <input id="chair_period" type="text" name="chair_period" value="{{ old('chair_period', $settings['chair_period'] ?? '') }}" required class="form-input @error('chair_period') border-error @enderror">
                    @error('chair_period') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5" for="chair_title">
                    <span class="form-label">Judul Sambutan</span>
                    <input id="chair_title" type="text" name="chair_title" value="{{ old('chair_title', $settings['chair_title'] ?? '') }}" required class="form-input @error('chair_title') border-error @enderror">
                    @error('chair_title') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5 md:col-span-2" for="chair_message">
                    <span class="form-label">Isi Sambutan</span>
                    <textarea id="chair_message" name="chair_message" rows="5" required class="form-input @error('chair_message') border-error @enderror">{{ old('chair_message', $settings['chair_message'] ?? '') }}</textarea>
                    @error('chair_message') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>
            </div>
        </section>

        <section class="pt-5 border-t border-outline-variant flex flex-col gap-4">
            <h2 class="font-headline text-title-lg text-on-surface">Visi &amp; Misi</h2>
            <div class="grid grid-cols-1 gap-5">
                <label class="flex flex-col gap-1.5" for="vision">
                    <span class="form-label">Visi</span>
                    <textarea id="vision" name="vision" rows="3" required class="form-input @error('vision') border-error @enderror">{{ old('vision', $settings['vision'] ?? '') }}</textarea>
                    @error('vision') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5" for="vision_note">
                    <span class="form-label">Catatan Visi</span>
                    <textarea id="vision_note" name="vision_note" rows="2" required class="form-input @error('vision_note') border-error @enderror">{{ old('vision_note', $settings['vision_note'] ?? '') }}</textarea>
                    @error('vision_note') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5" for="mission_title">
                    <span class="form-label">Judul Misi</span>
                    <input id="mission_title" type="text" name="mission_title" value="{{ old('mission_title', $settings['mission_title'] ?? '') }}" required class="form-input @error('mission_title') border-error @enderror">
                    @error('mission_title') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5" for="missions">
                    <span class="form-label">Butir Misi <span class="text-outline font-normal">(satu misi per baris)</span></span>
                    <textarea id="missions" name="missions" rows="5" required class="form-input @error('missions') border-error @enderror">{{ old('missions', implode("\n", $settings['missions'] ?? [])) }}</textarea>
                    @error('missions') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>
            </div>
        </section>

        <div class="pt-4 border-t border-outline-variant flex justify-end">
            <button type="submit" class="btn-primary px-6">Simpan Pengaturan</button>
        </div>
    </form>
@endsection
