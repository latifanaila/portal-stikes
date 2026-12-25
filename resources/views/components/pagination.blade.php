@props(['paginator', 'label' => 'data'])

@if ($paginator->total() > 0)
    <nav aria-label="Paginasi {{ $label }}" class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between pt-4 border-t border-outline-variant">
        <span class="font-body text-body-md text-on-surface-variant tabular-nums">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} {{ $label }}
        </span>

        @if ($paginator->hasPages())
            @php
                $current = $paginator->currentPage();
                $last = $paginator->lastPage();
                $start = max(1, min($current - 1, max(1, $last - 2)));
                $end = min($last, max($start + 2, $current + 1));

                $baseClass = 'inline-flex items-center justify-center gap-1 rounded-[8px] font-label text-label-md transition-colors duration-150';
                $inactiveClass = 'border border-outline-variant bg-surface text-on-surface hover:border-primary';
                $activeClass = 'bg-primary text-on-primary border border-primary';
            @endphp

            <div class="flex flex-wrap items-center gap-2">
                @if ($paginator->onFirstPage())
                    <span class="{{ $baseClass }} px-3 py-2 border border-outline-variant bg-surface text-outline opacity-50 cursor-not-allowed" aria-disabled="true">
                        <x-icon name="chevron-left" class="w-4 h-4" />
                        <span class="hidden sm:inline">Sebelumnya</span>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $baseClass }} {{ $inactiveClass }} px-3 py-2" aria-label="Halaman sebelumnya">
                        <x-icon name="chevron-left" class="w-4 h-4" />
                        <span class="hidden sm:inline">Sebelumnya</span>
                    </a>
                @endif

                @if ($start > 1)
                    <a href="{{ $paginator->url(1) }}" class="{{ $baseClass }} {{ $inactiveClass }} w-10 h-10 tabular-nums" aria-label="Halaman 1">1</a>
                    @if ($start > 2)
                        <span class="px-1 text-outline" aria-hidden="true">…</span>
                    @endif
                @endif

                @foreach ($paginator->getUrlRange($start, $end) as $page => $url)
                    @if ($page === $current)
                        <span class="{{ $baseClass }} {{ $activeClass }} w-10 h-10 tabular-nums" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="{{ $baseClass }} {{ $inactiveClass }} w-10 h-10 tabular-nums" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($end < $last)
                    @if ($end < $last - 1)
                        <span class="px-1 text-outline" aria-hidden="true">…</span>
                    @endif
                    <a href="{{ $paginator->url($last) }}" class="{{ $baseClass }} {{ $inactiveClass }} w-10 h-10 tabular-nums" aria-label="Halaman {{ $last }}">{{ $last }}</a>
                @endif

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $baseClass }} {{ $inactiveClass }} px-3 py-2" aria-label="Halaman berikutnya">
                        <span class="hidden sm:inline">Berikutnya</span>
                        <x-icon name="chevron-right" class="w-4 h-4" />
                    </a>
                @else
                    <span class="{{ $baseClass }} px-3 py-2 border border-outline-variant bg-surface text-outline opacity-50 cursor-not-allowed" aria-disabled="true">
                        <span class="hidden sm:inline">Berikutnya</span>
                        <x-icon name="chevron-right" class="w-4 h-4" />
                    </span>
                @endif
            </div>
        @endif
    </nav>
@endif
