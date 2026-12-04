<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(5);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 9999),
            'kind' => 'teardown',
            'pillar' => 'ai-news',
            'section' => 'ai-news',
            'deck' => fake()->sentence(12),
            'body' => fake()->paragraphs(3, true),
            'read_minutes' => 4,
            'is_featured' => false,
            'published_at' => now()->subDay(),
        ];
    }
}
