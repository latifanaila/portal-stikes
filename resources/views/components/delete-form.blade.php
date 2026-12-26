@props(['action', 'name' => 'data ini', 'label' => 'Hapus'])

<div x-data="{ open: false }" class="inline-block">
    <button type="button" @click="open = true" class="btn-danger">
        <x-icon name="trash" class="w-4 h-4" />
        <span>{{ $label }}</span>
    </button>

    <div x-show="open" x-cloak x-transition.opacity.duration.200ms class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-on-surface/50" role="dialog" aria-modal="true" aria-label="Konfirmasi hapus">
        <div @click.outside="open = false" class="w-full max-w-md bg-surface rounded-xl border border-outline-variant shadow-lg p-5 sm:p-6 flex flex-col gap-4">
            <div class="flex items-start gap-3">
                <span class="w-10 h-10 shrink-0 rounded-full bg-error-container text-on-error-container flex items-center justify-center">
                    <x-icon name="trash" class="w-5 h-5" />
                </span>
                <div class="flex flex-col gap-1">
                    <h2 class="font-headline text-title-lg text-on-surface">Konfirmasi Hapus</h2>
                    <p class="font-body text-body-md text-on-surface-variant">
                        Yakin ingin menghapus <span class="font-label text-on-surface">{{ $name }}</span>? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-2">
                <button type="button" @click="open = false" class="btn-secondary px-5 py-2.5">Batal</button>
                <form method="POST" action="{{ $action }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-[8px] bg-error text-on-error font-label text-label-lg hover:opacity-90 transition-opacity duration-150">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
