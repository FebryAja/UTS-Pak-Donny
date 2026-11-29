<?php

namespace Tests\Feature;

use App\Models\Article;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_one_sample_article_per_category(): void
    {
        $this->seed(DatabaseSeeder::class);

        $articles = Article::with(['author', 'category'])->get();

        $this->assertCount(5, $articles);
        $this->assertCount(5, $articles->pluck('category_id')->unique());
        $this->assertSame(
            ['admin', 'author'],
            $articles->pluck('author.role')->unique()->sort()->values()->all()
        );
    }

    public function test_demo_seeder_is_blocked_outside_local_and_testing_environments(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        $this->expectException(\RuntimeException::class);

        $this->seed(DatabaseSeeder::class);
    }
}
