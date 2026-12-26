<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = Str::title(fake()->unique()->sentence(6));

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('###'),
            'type' => Post::TYPE_BERITA,
            'category' => fake()->randomElement(['Akademik', 'Penelitian', 'Kemitraan', 'Pengabdian', 'Pelatihan']),
            'author' => 'Humas STIKes Banua Sehat',
            'content' => fake()->paragraph()."\n\n".fake()->paragraph(),
            'image' => null,
            'published_at' => now(),
        ];
    }

    public function berita(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_BERITA,
        ]);
    }

    public function pengumuman(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_PENGUMUMAN,
            'category' => fake()->randomElement(['Admisi', 'Akademik', 'Beasiswa', 'Praktik Klinik']),
        ]);
    }
}
