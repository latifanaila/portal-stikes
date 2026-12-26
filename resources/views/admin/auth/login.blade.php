@extends('layouts.auth', ['title' => 'Login Panel Admin'])

@section('content')
    <div class="w-full max-w-md bg-surface rounded-xl border border-outline-variant p-5 sm:p-8 shadow-sm flex flex-col gap-6">
        <div class="flex flex-col items-center text-center gap-2">
            <div class="w-14 h-14 rounded-[8px] bg-primary text-on-primary flex items-center justify-center">
                <x-icon name="logo" class="w-7 h-7" />
            </div>
            <h1 class="font-headline text-headline-md text-on-surface">Login Panel Admin</h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Masuk untuk mengelola berita kampus dan data lahan praktik klinik STIKes Banua Sehat.
            </p>
        </div>

        @if (session('status'))
            <div class="rounded-[8px] border border-success-container bg-success-container text-on-success-container px-4 py-3 font-body text-body-md" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-[8px] border border-error-container bg-error-container text-on-error-container px-4 py-3 font-body text-body-md" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4">
            @csrf

            <label class="flex flex-col gap-1" for="email">
                <span class="font-label text-label-md text-on-surface">Email Administrator</span>
                <span class="relative flex items-center">
                    <x-icon name="mail" class="w-5 h-5 absolute left-3 text-outline pointer-events-none" />
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           placeholder="admin@stikes.test" class="form-input pl-10 @error('email') border-error @enderror">
                </span>
            </label>

            <label class="flex flex-col gap-1" for="password">
                <span class="font-label text-label-md text-on-surface">Kata Sandi</span>
                <span class="relative flex items-center">
                    <x-icon name="lock" class="w-5 h-5 absolute left-3 text-outline pointer-events-none" />
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           placeholder="Masukkan kata sandi" class="form-input pl-10 @error('password') border-error @enderror">
                </span>
            </label>

            <label class="inline-flex items-center gap-2 cursor-pointer pt-1">
                <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded border-outline-variant text-primary focus:ring-primary">
                <span class="font-body text-body-sm text-on-surface-variant">Ingat sesi saya</span>
            </label>

            <button type="submit" class="w-full mt-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-[8px] bg-primary text-on-primary font-label text-label-lg hover:opacity-90 transition-opacity duration-150">
                <span>Masuk ke Dashboard</span>
                <x-icon name="arrow-right" class="w-4 h-4" />
            </button>
        </form>

        <div class="pt-4 border-t border-outline-variant text-center">
            <a href="{{ route('home') }}" class="font-label text-label-md text-on-surface-variant hover:text-primary inline-flex items-center gap-1.5">
                <x-icon name="arrow-left" class="w-4 h-4" />
                <span>Kembali ke Beranda Portal</span>
            </a>
        </div>
    </div>
@endsection
