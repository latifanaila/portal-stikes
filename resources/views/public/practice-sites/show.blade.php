@extends('layouts.public', ['title' => $site['name'], 'description' => $site['description']])

@section('content')
    <div class="max-w-6xl mx-auto px-4 md:px-8 py-8 md:py-12 flex flex-col gap-6 md:gap-gutter-xl">
        <a href="{{ route('practice-sites.index') }}" class="inline-flex items-center gap-1 self-start font-label text-label-lg text-primary hover:underline">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Lahan Praktik Klinik</span>
        </a>

        <div class="bg-surface rounded-lg lg:rounded-xl border border-outline-variant overflow-hidden shadow-sm grid grid-cols-1 lg:grid-cols-12">
            <div class="lg:col-span-6 bg-surface-container-low">
                <x-placeholder :variant="$site['image']" :path="$site['image_path'] ?? null" :alt="$site['image_alt']" class="w-full h-56 sm:h-72 lg:h-full lg:min-h-[28rem]" />
            </div>

            <div class="lg:col-span-6 p-5 md:p-8 flex flex-col justify-between gap-6">
                <div class="flex flex-col gap-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <x-badge :tone="$site['type_tone']">{{ $site['type'] }}</x-badge>
                        <x-badge tone="success" class="font-mono tabular-nums">Kapasitas: {{ $site['capacity'] }} Mahasiswa</x-badge>
                    </div>

                    <div class="flex flex-col gap-1">
                        <span class="font-mono text-label-sm text-outline">Kode Lahan: {{ $site['code'] }}</span>
                        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface text-balance">{{ $site['name'] }}</h1>
                    </div>

                    <div class="grid grid-cols-1 gap-4 pt-4 border-t border-outline-variant">
                        <div class="flex items-start gap-2">
                            <x-icon name="map-pin" class="w-5 h-5 text-primary mt-0.5 shrink-0" />
                            <div>
                                <p class="font-label text-label-md text-on-surface">Alamat Lengkap</p>
                                <p class="font-body text-body-md text-on-surface-variant">{{ $site['address'] }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-2">
                            <x-icon name="user" class="w-5 h-5 text-primary mt-0.5 shrink-0" />
                            <div>
                                <p class="font-label text-label-md text-on-surface">Pembimbing Klinik (CI)</p>
                                <p class="font-body text-body-md text-on-surface-variant">{{ $site['supervisor'] }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-2">
                            <x-icon name="users" class="w-5 h-5 text-primary mt-0.5 shrink-0" />
                            <div>
                                <p class="font-label text-label-md text-on-surface">Kapasitas &amp; Program Studi</p>
                                <p class="font-body text-body-md text-on-surface-variant tabular-nums">
                                    {{ $site['capacity'] }} Mahasiswa per periode ({{ $site['program_names'] }})
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-outline-variant">
                        <h2 class="font-headline text-title-lg text-on-surface mb-1">Deskripsi Lahan Praktik</h2>
                        <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $site['description'] }}</p>
                    </div>
                </div>

                <div class="pt-4 border-t border-outline-variant flex flex-wrap items-center gap-2">
                    <a href="{{ route('practice-sites.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-[8px] bg-surface text-primary border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-150">
                        <x-icon name="arrow-left" class="w-4 h-4" />
                        <span>Daftar Lahan Praktik</span>
                    </a>
                    <a href="{{ route('practice-sites.index', ['program_studi' => $site['program_slugs'][0]]) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-[8px] bg-surface text-on-surface-variant border border-outline-variant font-label text-label-lg hover:border-primary hover:text-primary transition-colors duration-150">
                        <span>Lahan Sejenis</span>
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
