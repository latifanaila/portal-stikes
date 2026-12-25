@props(['program', 'linkMode' => 'detail', 'background' => 'surface'])

@php
    $iconBox = match ($program['tone'] ?? 'primary') {
        'tertiary' => 'bg-tertiary-container text-on-tertiary-container',
        default => 'bg-primary-container text-on-primary-container',
    };
    $cardBg = $background === 'background' ? 'bg-background' : 'bg-surface';
@endphp

<article class="h-full flex flex-col justify-between {{ $cardBg }} rounded-lg border border-outline-variant p-6 shadow-sm hover:shadow-md transition-shadow duration-150">
    <div class="flex flex-col gap-4">
        <div class="w-12 h-12 rounded-md {{ $iconBox }} flex items-center justify-center shrink-0">
            <x-icon :name="$program['icon']" class="w-6 h-6" />
        </div>
        <div class="flex flex-col gap-2">
            <x-badge :tone="$program['accreditation_tone'] ?? 'primary'" class="self-start">{{ $program['accreditation'] }}</x-badge>
            <h3 class="font-headline text-headline-sm text-on-surface text-balance">
                <a href="{{ route('study-programs.show', $program['slug']) }}" class="hover:text-primary transition-colors duration-150">
                    {{ $program['name'] }}
                </a>
            </h3>
        </div>
        <p class="font-body text-body-md text-on-surface-variant">{{ $program['description'] }}</p>
        @if (isset($program['practice_site_count']))
            <p class="font-mono text-label-sm text-primary tabular-nums">{{ $program['practice_site_count'] }} lahan praktik aktif</p>
        @endif
    </div>
    <footer class="pt-4 mt-6 border-t border-outline-variant flex flex-wrap items-center justify-between gap-x-3 gap-y-2">
        <span class="font-mono text-label-sm text-on-surface-variant tabular-nums">{{ $program['duration'] }} • Gelar {{ $program['degree'] }}</span>
        @if ($linkMode === 'practice')
            <a href="{{ route('practice-sites.index', ['program_studi' => $program['slug']]) }}" class="font-label text-label-md text-primary inline-flex items-center gap-1 hover:underline whitespace-nowrap">
                <span>Lahan Praktik</span>
                <x-icon name="arrow-right" class="w-4 h-4" />
            </a>
        @else
            <a href="{{ route('study-programs.show', $program['slug']) }}" class="font-label text-label-md text-primary inline-flex items-center gap-1 hover:underline whitespace-nowrap">
                <span>Lihat Detail</span>
                <x-icon name="arrow-right" class="w-4 h-4" />
            </a>
        @endif
    </footer>
</article>
