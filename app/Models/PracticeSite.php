<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\PracticeSiteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PracticeSite extends Model
{
    /** @use HasFactory<PracticeSiteFactory> */
    use HasFactory, HasUniqueSlug;

    protected $fillable = [
        'study_program_id',
        'code',
        'name',
        'slug',
        'type',
        'address',
        'city',
        'supervisor',
        'capacity',
        'description',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (PracticeSite $site): void {
            if ($site->study_program_id) {
                $site->studyPrograms()->syncWithoutDetaching([$site->study_program_id]);
            }
        });
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function studyPrograms(): BelongsToMany
    {
        return $this->belongsToMany(StudyProgram::class)->withTimestamps();
    }

    public function typeTone(): string
    {
        return match (strtolower($this->type)) {
            'rumah sakit' => 'primary',
            'puskesmas', 'apotek' => 'tertiary',
            default => 'secondary',
        };
    }

    public function imageVariant(): string
    {
        return match (strtolower($this->type)) {
            'rumah sakit' => 'hospital',
            'puskesmas' => 'puskesmas',
            'apotek' => 'apotek',
            default => 'clinic',
        };
    }

    public function imageAlt(): string
    {
        return 'Ilustrasi lahan praktik '.$this->name;
    }
}
