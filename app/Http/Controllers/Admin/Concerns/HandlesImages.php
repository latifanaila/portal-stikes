<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesImages
{
    protected function mediaDisk(): string
    {
        return (string) config('media.media_disk', 'public');
    }

    protected function storeImage(UploadedFile $file, string $folder): string
    {
        $path = Storage::disk($this->mediaDisk())->putFile($folder, $file);

        if (! is_string($path) || $path === '') {
            throw new \RuntimeException('Gagal menyimpan gambar ke penyimpanan media.');
        }

        return $path;
    }

    protected function deleteImage(?string $path): void
    {
        if (! $path) {
            return;
        }

        $disk = Storage::disk($this->mediaDisk());

        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }
}
