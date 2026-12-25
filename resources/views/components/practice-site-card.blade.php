@props(['site'])

@php
    $capacityTone = $site['capacity'] >= 12 ? 'success' : 'warning';
@endphp

<article class="h-full flex flex-col justify-between bg-surface rounded-lg border border-outline-variant p-6 shadow-sm hover:shadow-md transition-shadow duration-150">
    <div class="flex flex-col gap-2">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <x-badge :tone="$site['type_tone']">{{ $site['type'] }}</x-badge>
            <x-badge :tone="$capacityTone" class="font-mono tabular-nums">Kapasitas: {{ $site['capacity'] }}</x-badge>
        </div>
        <h2 class="font-headline text-title-lg text-on-surface pt-1 text-balance">
            <a href="{{ route('practice-sites.show', $site['slug']) }}" class="hover:text-primary transition-colors duration-150">
                {{ $site['name'] }}
            </a>
        </h2>
        <div class="flex items-center gap-1 text-on-surface-variant">
            <x-icon name="map-pin" class="w-4 h-4 text-outline shrink-0" />
            <span class="font-body text-body-md">{{ $site['city'] }}</span>
        </div>
        <p class="font-body text-body-sm text-on-surface-variant">Program Studi: {{ $site['program_names'] }}</p>
    </div>
    <footer class="pt-4 mt-6 border-t border-outline-variant flex items-center justify-between">
        <a href="{{ route('practice-sites.show', $site['slug']) }}" class="font-label text-label-md text-primary inline-flex items-center gap-1 hover:underline">
            <span>Lihat Detail Lahan</span>
            <x-icon name="arrow-right" class="w-4 h-4" />
        </a>
    </footer>
</article>
