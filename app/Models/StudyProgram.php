<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\StudyProgramFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class StudyProgram extends Model
{
    /** @use HasFactory<StudyProgramFactory> */
    use HasFactory, HasUniqueSlug;

    protected $fillable = [
        'name',
        'slug',
        'level',
        'degree',
        'duration',
        'accreditation',
        'accreditation_tone',
        'icon',
        'tone',
        'description',
        'overview',
        'highlights',
    ];

    protected function casts(): array
    {
        return [
            'overview' => 'array',
            'highlights' => 'array',
        ];
    }

    public function practiceSites(): BelongsToMany
    {
        return $this->belongsToMany(PracticeSite::class)->withTimestamps();
    }
}
