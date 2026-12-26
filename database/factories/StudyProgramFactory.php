<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Program Studi '.fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'level' => fake()->randomElement(['Sarjana (S1)', 'Diploma Tiga (D3)']),
            'degree' => fake()->randomElement(['S.Kep', 'A.Md.Keb', 'A.Md.Farm']),
            'duration' => fake()->randomElement(['6 Semester', '8 Semester']),
            'accreditation' => 'Akreditasi Baik Sekali',
            'accreditation_tone' => fake()->randomElement(['primary', 'tertiary']),
            'icon' => fake()->randomElement(['activity', 'heart', 'pill']),
            'tone' => fake()->randomElement(['primary', 'tertiary']),
            'description' => fake()->sentence(14),
            'overview' => [fake()->paragraph(), fake()->paragraph()],
            'highlights' => [fake()->sentence(), fake()->sentence()],
        ];
    }
}
