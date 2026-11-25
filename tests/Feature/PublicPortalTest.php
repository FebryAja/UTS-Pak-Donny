<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Http::fake([
            'https://dev.to/*' => Http::response([], 200),
            'https://hn.algolia.com/*' => Http::response(['hits' => []], 200),
        ]);
    }

    public function test_home_displays_published_articles_and_hides_drafts(): void
    {
        $author = User::factory()->create();
        $category = Category::factory()->create(['name' => 'Teknologi', 'slug' => 'teknologi']);

        $published = Article::factory()->create([
            'user_id' => $author->id,
            'category_id' => $category->id,
            'title' => 'Berita Terbit Pertama',
            'status' => Article::STATUS_PUBLISHED,
            'published_at' => now()->subHour(),
        ]);

        $draft = Article::factory()->draft()->create([
            'user_id' => $author->id,
            'category_id' => $category->id,
            'title' => 'Berita Rahasia Draft',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee($published->title);
        $response->assertDontSee($draft->title);
    }

    public function test_article_detail_shows_published_article_and_increments_views(): void
    {
        $article = Article::factory()->create([
            'title' => 'Detail Berita Laravel',
            'views' => 10,
        ]);

        $response = $this->get(route('articles.show', $article));

        $response->assertOk();
        $response->assertSee('Detail Berita Laravel');
        $this->assertSame(11, $article->fresh()->views);
    }

    public function test_guest_cannot_view_draft_article_on_public_route(): void
    {
        $draft = Article::factory()->draft()->create();

        $this->get(route('articles.show', $draft))->assertNotFound();
    }

    public function test_category_and_tag_archives_filter_articles(): void
    {
        $catA = Category::factory()->create(['name' => 'Kampus', 'slug' => 'kampus']);
        $catB = Category::factory()->create(['name' => 'Olahraga', 'slug' => 'olahraga']);
        $tag = Tag::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);

        $articleA = Article::factory()->create(['category_id' => $catA->id, 'title' => 'Artikel Kampus']);
        $articleA->tags()->attach($tag);

        $articleB = Article::factory()->create(['category_id' => $catB->id, 'title' => 'Artikel Olahraga']);

        $this->get(route('categories.show', $catA))
            ->assertOk()
            ->assertSee('Artikel Kampus')
            ->assertViewHas('articles', fn ($articles) => $articles->count() === 1 && $articles->first()->is($articleA) && ! $articles->contains($articleB));

        $this->get(route('tags.show', $tag))
            ->assertOk()
            ->assertSee('Artikel Kampus')
            ->assertViewHas('articles', fn ($articles) => $articles->count() === 1 && $articles->first()->is($articleA) && ! $articles->contains($articleB));
    }
}
