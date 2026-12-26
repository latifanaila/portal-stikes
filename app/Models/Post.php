<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory, HasUniqueSlug;

    public const TYPE_BERITA = 'berita';

    public const TYPE_PENGUMUMAN = 'pengumuman';

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'type',
        'category',
        'author',
        'content',
        'image',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    protected function slugSource(): string
    {
        return $this->title;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getExcerptAttribute(): string
    {
        $plain = trim((string) preg_replace('/\s+/u', ' ', strip_tags((string) $this->content)));

        return str($plain)->limit(160)->toString();
    }

    public function paragraphs(): array
    {
        return collect(preg_split('/\r\n|\r|\n+/', trim((string) $this->content)))
            ->map(fn (string $paragraph) => trim($paragraph))
            ->filter()
            ->values()
            ->all();
    }

    public function categoryTone(): string
    {
        return match ($this->category) {
            'Penelitian', 'Pengabdian', 'Beasiswa', 'Praktik Klinik' => 'tertiary',
            'Pelatihan' => 'secondary',
            default => 'primary',
        };
    }

    public function imageVariant(): string
    {
        $haystack = strtolower($this->title.' '.$this->category);

        return match (true) {
            str_contains($haystack, 'farmasi'), str_contains($haystack, 'herbal'), str_contains($haystack, 'apotek') => 'pharmacy',
            str_contains($haystack, 'puskesmas'), str_contains($haystack, 'stunting') => 'puskesmas',
            str_contains($haystack, 'rumah sakit'), str_contains($haystack, 'stase'), str_contains($haystack, 'mou') => 'hospital',
            str_contains($haystack, 'keperawatan') => 'nursing',
            default => 'campus',
        };
    }

    public function imageAlt(): string
    {
        return 'Ilustrasi '.$this->title;
    }
}
