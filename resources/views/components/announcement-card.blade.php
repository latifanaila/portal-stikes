@props(['announcement'])

<a href="{{ route('announcements.show', $announcement['slug']) }}"
   class="group h-full bg-surface rounded-lg border border-outline-variant p-4 flex flex-col justify-between gap-2 shadow-sm hover:border-primary hover:shadow-md transition-all duration-150">
    <div class="flex flex-col gap-2">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <x-badge :tone="$announcement['category_tone']">{{ $announcement['category'] }}</x-badge>
            <span class="font-mono text-label-sm text-outline tabular-nums whitespace-nowrap">{{ $announcement['date_label'] }}</span>
        </div>
        <h3 class="font-headline text-title-md text-on-surface text-balance group-hover:text-primary transition-colors duration-150">
            {{ $announcement['title'] }}
        </h3>
    </div>
    <p class="font-body text-body-sm text-on-surface-variant">{{ $announcement['excerpt'] }}</p>
</a>
