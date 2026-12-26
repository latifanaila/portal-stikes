<?php

namespace App\Models;

use Database\Factories\FacilityFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    /** @use HasFactory<FacilityFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image',
    ];

    public function iconName(): string
    {
        $name = strtolower($this->name);

        return match (true) {
            str_contains($name, 'lab'), str_contains($name, 'klinik') => str_contains($name, 'farmasi') ? 'flask' : 'activity',
            str_contains($name, 'perpustakaan'), str_contains($name, 'buku') => 'book',
            str_contains($name, 'mitra'), str_contains($name, 'lahan') => 'building',
            default => 'hospital',
        };
    }

    public function imageVariant(): string
    {
        return match ($this->iconName()) {
            'flask' => 'pharmacy',
            'activity' => 'nursing',
            'building' => 'hospital',
            default => 'campus',
        };
    }
}
