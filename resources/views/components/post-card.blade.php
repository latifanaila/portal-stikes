@props(['post', 'cta' => 'Baca Selengkapnya'])

<article class="group h-full flex flex-col justify-between bg-surface rounded-lg border border-outline-variant overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-150">
    <div>
        <a href="{{ route('posts.show', $post['slug']) }}" class="block overflow-hidden bg-surface-container-low" tabindex="-1" aria-hidden="true">
            <x-placeholder :variant="$post['image']" :path="$post['image_path'] ?? null" :alt="$post['image_alt']" class="w-full h-44 sm:h-48 transition-transform duration-200 group-hover:scale-[1.02]" />
        </a>
        <div class="p-4 sm:p-6 flex flex-col gap-2">
            <x-badge :tone="$post['category_tone']" class="self-start">{{ $post['category'] }}</x-badge>
            <h3 class="font-headline text-title-lg text-on-surface text-balance">
                <a href="{{ route('posts.show', $post['slug']) }}" class="hover:text-primary transition-colors duration-150">
                    {{ $post['title'] }}
                </a>
            </h3>
            <p class="font-body text-body-md text-on-surface-variant">{{ $post['excerpt'] }}</p>
        </div>
    </div>
    <footer class="px-4 sm:px-6 py-4 border-t border-outline-variant flex items-center justify-between gap-3">
        <span class="font-mono text-label-sm text-outline tabular-nums whitespace-nowrap">{{ $post['date_label'] }}</span>
        <a href="{{ route('posts.show', $post['slug']) }}" class="font-label text-label-md text-primary inline-flex items-center gap-1 hover:underline whitespace-nowrap">
            <span>{{ $cta }}</span>
            <x-icon name="arrow-right" class="w-4 h-4" />
        </a>
    </footer>
</article>
