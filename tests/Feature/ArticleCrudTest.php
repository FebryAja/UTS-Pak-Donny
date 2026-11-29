<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_author_can_create_update_and_delete_own_article(): void
    {
        $author = User::factory()->create(['role' => User::ROLE_AUTHOR]);
        $category = Category::factory()->create();
        $tag = Tag::factory()->create();

        $this->actingAs($author);

        $markdownContent = "### **Bagian Utama**\n\nParagraf dengan *teks miring*.";

        // Create
        $createResponse = $this->post(route('dashboard.articles.store'), [
            'title' => 'Tutorial Laravel 13 Untuk Pemula',
            'category_id' => $category->id,
            'excerpt' => 'Ringkasan singkat mengenai framework Laravel 13.',
            'content' => $markdownContent,
            'status' => Article::STATUS_PUBLISHED,
            'tags' => [$tag->id],
        ]);

        $createResponse->assertRedirect(route('dashboard.articles.index'));

        $article = Article::where('title', 'Tutorial Laravel 13 Untuk Pemula')->firstOrFail();
        $this->assertSame($author->id, $article->user_id);
        $this->assertTrue($article->tags->contains($tag));
        $this->assertSame($markdownContent, $article->content);

        // Update
        $updateResponse = $this->put(route('dashboard.articles.update', $article), [
            'title' => 'Tutorial Laravel 13 Edisi Revisi',
            'category_id' => $category->id,
            'excerpt' => 'Ringkasan yang telah diperbarui.',
            'content' => 'Konten berita yang sudah diperbarui untuk pengujian CRUD.',
            'status' => Article::STATUS_DRAFT,
        ]);

        $updateResponse->assertRedirect(route('dashboard.articles.index'));
        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'title' => 'Tutorial Laravel 13 Edisi Revisi',
            'status' => Article::STATUS_DRAFT,
        ]);

        // Delete
        $article->refresh();
        $deleteResponse = $this->delete(route('dashboard.articles.destroy', $article));
        $deleteResponse->assertRedirect(route('dashboard.articles.index'));
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_author_cannot_edit_or_delete_another_authors_article(): void
    {
        $authorA = User::factory()->create(['role' => User::ROLE_AUTHOR]);
        $authorB = User::factory()->create(['role' => User::ROLE_AUTHOR]);
        $articleA = Article::factory()->create(['user_id' => $authorA->id]);

        $this->actingAs($authorB);

        $this->get(route('dashboard.articles.edit', $articleA))->assertForbidden();
        $this->delete(route('dashboard.articles.destroy', $articleA))->assertForbidden();
    }

    public function test_admin_can_edit_and_delete_any_article(): void
    {
        $admin = User::factory()->admin()->create();
        $author = User::factory()->create(['role' => User::ROLE_AUTHOR]);
        $article = Article::factory()->create(['user_id' => $author->id]);

        $this->actingAs($admin);

        $this->get(route('dashboard.articles.edit', $article))->assertOk();
        $this->delete(route('dashboard.articles.destroy', $article))
            ->assertRedirect(route('dashboard.articles.index'));
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_article_creation_validates_required_fields(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('dashboard.articles.store'), [
            'title' => '',
            'content' => 'pendek',
        ]);

        $response->assertSessionHasErrors(['title', 'category_id', 'excerpt', 'content', 'status']);
    }
}
