<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Services\TechNewsApiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TechNewsApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_public_tech_wire_displays_devto_and_hackernews_items(): void
    {
        Http::fake([
            'https://dev.to/api/articles*' => Http::response([
                [
                    'id' => 9001,
                    'title' => 'Zero-Day SSRF Mitigation Guide',
                    'description' => 'Blocking internal metadata SSRF attacks cleanly.',
                    'url' => 'https://dev.to/cyberpost/zero-day-ssrf',
                    'cover_image' => null,
                    'published_at' => '2026-11-24T10:00:00Z',
                    'tag_list' => ['cybersecurity', 'appsec'],
                    'user' => ['name' => 'SecResearcher'],
                    'public_reactions_count' => 42,
                ],
            ], 200),
            'https://hn.algolia.com/api/v1/search*' => Http::response([
                'hits' => [
                    [
                        'objectID' => '15195510',
                        'title' => 'Classic 2017 Cybersecurity Breach Analysis',
                        'url' => 'https://example.com/classic-breach',
                        'points' => 950,
                        'created_at' => '2017-09-07T20:41:25Z',
                        'author' => 'sec_archive',
                    ],
                ],
            ], 200),
        ]);

        $this->get(route('tech-wire', ['source' => 'devto', 'topic' => 'cybersecurity', 'timeframe' => 'latest']))
            ->assertOk()
            ->assertSee('Zero-Day SSRF Mitigation Guide');

        $this->get(route('tech-wire', ['source' => 'hn', 'topic' => 'cybersecurity', 'timeframe' => 'archive']))
            ->assertOk()
            ->assertSee('Classic 2017 Cybersecurity Breach Analysis');
    }

    public function test_non_admin_cannot_access_api_news_importer(): void
    {
        $author = User::factory()->create(['role' => User::ROLE_AUTHOR]);
        $this->actingAs($author);

        $this->get(route('dashboard.api-news.index'))->assertForbidden();
        $this->post(route('dashboard.api-news.import'), [])->assertForbidden();
    }

    public function test_admin_can_import_tech_article_from_api_into_database(): void
    {
        Http::fake([
            'https://dev.to/api/articles/5114373' => Http::response([
                'body_markdown' => 'Konten lengkap artikel cybersecurity dari API DEV.to.',
            ], 200),
        ]);

        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'Cybersecurity', 'slug' => 'cybersecurity']);

        $this->actingAs($admin);

        $response = $this->post(route('dashboard.api-news.import'), [
            'title' => 'AI-Driven Attacks in 2026',
            'excerpt' => 'Ringkasan analisis ancaman siber berbasis AI.',
            'source_url' => 'https://dev.to/cyberpost/ai-driven-attacks-2026',
            'source_name' => 'DEV.to Tech API',
            'source_key' => 'devto',
            'external_id' => '5114373',
            'published_at' => '2026-11-25T07:53:35Z',
            'category_id' => $category->id,
            'status' => Article::STATUS_PUBLISHED,
            'tags' => 'cybersecurity,ai,' . str_repeat('x', 100),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('articles', [
            'title' => 'AI-Driven Attacks in 2026',
            'source_name' => 'DEV.to Tech API',
            'source_url' => 'https://dev.to/cyberpost/ai-driven-attacks-2026',
            'status' => Article::STATUS_PUBLISHED,
        ]);
        $this->assertDatabaseHas('tags', [
            'name' => str_repeat('x', 60),
            'slug' => str_repeat('x', 60),
        ]);
    }

    public function test_import_rejects_source_urls_longer_than_the_storage_column(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        $this->actingAs($admin);

        $this->post(route('dashboard.api-news.import'), [
            'title' => 'Artikel URL Panjang',
            'source_url' => 'https://dev.to/' . str_repeat('a', 500),
            'category_id' => $category->id,
            'status' => Article::STATUS_DRAFT,
        ])->assertSessionHasErrors('source_url');

        $this->assertDatabaseMissing('articles', ['title' => 'Artikel URL Panjang']);
    }

    public function test_feed_normalizes_unknown_topics_before_caching_and_handles_missing_scores(): void
    {
        Http::fake([
            'https://dev.to/api/articles*' => Http::response([
                [
                    'id' => 9090,
                    'title' => 'DEV.to item without optional fields',
                    'url' => 'https://dev.to/example/optional-fields',
                ],
            ], 200),
            'https://hn.algolia.com/api/v1/search_by_date*' => Http::response([
                'hits' => [[
                    'objectID' => 'optional-score',
                    'title' => 'Hacker News item without points',
                    'url' => 'https://example.test/article',
                ]],
            ], 200),
        ]);

        $service = app(TechNewsApiService::class);
        $firstFeed = $service->fetch('devto', str_repeat('a', 1000), 'latest', 12);
        $secondFeed = $service->fetch('devto', str_repeat('b', 1000), 'latest', 12);
        $hnFeed = $service->fetch('hn', 'cybersecurity', 'latest', 12);

        $this->assertSame($firstFeed, $secondFeed);
        $this->assertSame(0, $hnFeed['items'][0]['points']);
        Http::assertSentCount(2);
    }

    public function test_api_news_page_renders_cleanly_from_serialized_database_cache(): void
    {
        config(['cache.default' => 'database']);

        Http::fake([
            'https://dev.to/api/articles*' => Http::response([
                [
                    'id' => 9002,
                    'title' => 'Cached Security Article',
                    'description' => 'Testing database cache unserialization without Carbon object.',
                    'url' => 'https://dev.to/cyberpost/cached-security-article',
                    'cover_image' => null,
                    'published_at' => '2026-11-25T08:00:00Z',
                    'tag_list' => ['cybersecurity'],
                    'user' => ['name' => 'CacheTester'],
                    'public_reactions_count' => 15,
                ],
            ], 200),
        ]);

        $admin = User::factory()->admin()->create();
        Category::factory()->create();
        $this->actingAs($admin);

        // First request populates serialized database cache; second request reads from cache
        $this->get(route('dashboard.api-news.index'))->assertOk()->assertSee('Cached Security Article');
        $this->get(route('dashboard.api-news.index'))->assertOk()->assertSee('Cached Security Article');
    }
}
