<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DashboardViewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_render_all_dashboard_pages(): void
    {
        Http::fake([
            'https://dev.to/*' => Http::response([], 200),
            'https://hn.algolia.com/*' => Http::response(['hits' => []], 200),
        ]);
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        $tag = Tag::factory()->create();
        $article = Article::factory()->create([
            'user_id' => $admin->id,
            'category_id' => $category->id,
        ]);
        $comment = Comment::factory()->create(['article_id' => $article->id]);

        $this->actingAs($admin);

        $this->get(route('dashboard.index'))->assertOk();
        $this->get(route('dashboard.articles.index'))->assertOk();
        $this->get(route('dashboard.articles.create'))->assertOk();
        $this->get(route('dashboard.articles.show', $article))->assertOk();
        $this->get(route('dashboard.articles.edit', $article))->assertOk();
        $this->get(route('dashboard.categories.index'))->assertOk();
        $this->get(route('dashboard.categories.create'))->assertOk();
        $this->get(route('dashboard.categories.edit', $category))->assertOk();
        $this->get(route('dashboard.tags.index'))->assertOk();
        $this->get(route('dashboard.tags.create'))->assertOk();
        $this->get(route('dashboard.tags.edit', $tag))->assertOk();
        $this->get(route('dashboard.comments.index'))->assertOk();
        $this->get(route('dashboard.comments.edit', $comment))->assertOk();
        $this->get(route('dashboard.api-news.index'))->assertOk();
        $this->get(route('dashboard.profile.edit'))->assertOk();
    }
}
