<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Fasilitas '.Str::title(fake()->unique()->words(2, true));

        return [
            'name' => $name,
            'description' => fake()->sentence(14),
            'image' => null,
        ];
    }
}
