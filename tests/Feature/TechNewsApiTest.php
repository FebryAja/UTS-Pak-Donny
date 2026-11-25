<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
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
            'tags' => 'cybersecurity,ai',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('articles', [
            'title' => 'AI-Driven Attacks in 2026',
            'source_name' => 'DEV.to Tech API',
            'source_url' => 'https://dev.to/cyberpost/ai-driven-attacks-2026',
            'status' => Article::STATUS_PUBLISHED,
        ]);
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
