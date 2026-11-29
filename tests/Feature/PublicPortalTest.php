<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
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

    public function test_layout_caches_article_and_category_attributes_as_arrays(): void
    {
        $category = Category::factory()->create();
        Article::factory()->create(['category_id' => $category->id]);

        $this->get(route('home'))->assertOk();

        $this->assertIsArray(Cache::get('cyberpost_breaking_news_v2'));
        $this->assertIsArray(Cache::get('cyberpost_nav_categories_v2'));
    }

    public function test_future_published_articles_are_not_shown_in_the_breaking_news_bar(): void
    {
        Cache::flush();
        $futureArticle = Article::factory()->create([
            'title' => 'Berita Terjadwal Masa Depan',
            'status' => Article::STATUS_PUBLISHED,
            'published_at' => now()->addDay(),
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee($futureArticle->title);
    }

    public function test_article_detail_shows_published_article_and_increments_views(): void
    {
        $article = Article::factory()->create([
            'title' => 'Detail Berita Laravel',
            'content' => "### **Format Markdown**\n\nParagraf berita.\n\n<script>alert(1)</script>",
            'views' => 10,
        ]);

        $response = $this->get(route('articles.show', $article));

        $response->assertOk();
        $response->assertSee('Detail Berita Laravel');
        $response->assertSee('<h3><strong>Format Markdown</strong></h3>', false);
        $response->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
        $response->assertDontSee('<script>alert(1)</script>', false);
        $this->assertSame(11, $article->fresh()->views);
    }

    public function test_tech_wire_detail_route_renders_its_view(): void
    {
        Http::fake([
            'https://dev.to/api/articles/123' => Http::response([
                'id' => 123,
                'title' => 'Artikel Tech Wire Test',
                'description' => 'Ringkasan artikel.',
                'published_at' => now()->toIso8601String(),
                'body_html' => '<p>Isi artikel.</p>',
                'body_markdown' => "### **Judul DEV.to**\n\nIsi artikel.",
                'url' => 'https://dev.to/example',
                'cover_image' => null,
                'social_image' => null,
                'user' => ['name' => 'Penulis Test'],
                'tag_list' => [],
            ], 200),
        ]);

        $this->get(route('tech-wire.show', ['source' => 'devto', 'id' => '123']))
            ->assertOk()
            ->assertViewIs('tech-wire.show')
            ->assertSee('Artikel Tech Wire Test')
            ->assertSee('<h3><strong>Judul DEV.to</strong></h3>', false);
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
