<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => rtrim(fake()->sentence(6), '.'),
            'body' => fake()->paragraphs(3, true),
            'author' => fake()->name(),
            'status' => fake()->randomElement(['draft', 'published', 'published']),
            'views' => fake()->numberBetween(0, 5000),
        ];
    }
}