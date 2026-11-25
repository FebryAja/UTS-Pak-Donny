<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(7);

        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(4)),
            'excerpt' => fake()->paragraph(2),
            'content' => collect(fake()->paragraphs(5))->implode("\n\n"),
            'thumbnail' => null,
            'status' => Article::STATUS_PUBLISHED,
            'is_featured' => false,
            'views' => fake()->numberBetween(10, 500),
            'published_at' => now()->subDays(fake()->numberBetween(0, 14)),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Article::STATUS_DRAFT,
            'published_at' => null,
        ]);
    }
}
