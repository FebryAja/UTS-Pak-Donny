<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_reader_can_submit_comment_on_published_article(): void
    {
        $article = Article::factory()->create();

        $response = $this->post(route('articles.comments.store', $article), [
            'author_name' => 'Budi Santoso',
            'author_email' => 'budi@kampus.ac.id',
            'body' => 'Artikel yang sangat informatif untuk mahasiswa.',
        ]);

        $response->assertRedirect(route('articles.show', $article).'#komentar');
        $this->assertDatabaseHas('comments', [
            'article_id' => $article->id,
            'author_name' => 'Budi Santoso',
            'is_approved' => true,
        ]);
    }

    public function test_admin_can_moderate_and_delete_comments(): void
    {
        $admin = User::factory()->admin()->create();
        $comment = Comment::factory()->create(['is_approved' => true]);

        $this->actingAs($admin);

        $this->put(route('dashboard.comments.update', $comment), [
            'author_name' => 'Budi Revisi',
            'body' => 'Komentar yang sudah dimoderasi.',
            'is_approved' => false,
        ])->assertRedirect(route('dashboard.comments.index'));

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'author_name' => 'Budi Revisi',
            'is_approved' => false,
        ]);

        $this->delete(route('dashboard.comments.destroy', $comment))
            ->assertRedirect(route('dashboard.comments.index'));
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }
}
