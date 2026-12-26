<?php

namespace Database\Factories;

use App\Models\PracticeSite;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PracticeSite>
 */
class PracticeSiteFactory extends Factory
{
    public function definition(): array
    {
        $name = Str::title(fake()->unique()->company());

        return [
            'study_program_id' => null,
            'code' => 'LP-'.fake()->unique()->numerify('###'),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'type' => fake()->randomElement(['Rumah Sakit', 'Puskesmas', 'Klinik', 'Apotek']),
            'address' => fake()->address(),
            'city' => fake()->randomElement(['Kota Banjarmasin', 'Kota Banjarbaru', 'Martapura, Kab. Banjar']),
            'supervisor' => 'Ns. '.fake()->name(),
            'capacity' => fake()->numberBetween(6, 40),
            'description' => fake()->paragraph(),
            'image' => null,
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    public function configure(): static
    {
        return $this->afterCreating(function (PracticeSite $site): void {
            if ($site->studyPrograms()->count() === 0) {
                $program = $site->study_program_id
                    ? StudyProgram::find($site->study_program_id)
                    : StudyProgram::factory()->create();

                if ($program) {
                    $site->studyPrograms()->syncWithoutDetaching([$program->id]);
                    if (! $site->study_program_id) {
                        $site->forceFill(['study_program_id' => $program->id])->saveQuietly();
                    }
                }
            }
        });
    }
}
