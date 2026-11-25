<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTagCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_author_cannot_access_categories_or_tags_crud(): void
    {
        $author = User::factory()->create(['role' => User::ROLE_AUTHOR]);
        $this->actingAs($author);

        $this->get(route('dashboard.categories.index'))->assertForbidden();
        $this->post(route('dashboard.categories.store'), ['name' => 'Baru'])->assertForbidden();

        $this->get(route('dashboard.tags.index'))->assertForbidden();
        $this->post(route('dashboard.tags.store'), ['name' => 'TagBaru'])->assertForbidden();
    }

    public function test_admin_can_perform_crud_on_categories(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        // Create
        $this->post(route('dashboard.categories.store'), [
            'name' => 'Sains',
            'description' => 'Berita riset dan sains.',
        ])->assertRedirect(route('dashboard.categories.index'));

        $category = Category::where('slug', 'sains')->firstOrFail();

        // Update
        $this->put(route('dashboard.categories.update', $category), [
            'name' => 'Sains Terapan',
            'description' => 'Deskripsi baru',
        ])->assertRedirect(route('dashboard.categories.index'));

        $category->refresh();
        $this->assertSame('sains-terapan', $category->slug);

        // Delete
        $this->delete(route('dashboard.categories.destroy', $category))
            ->assertRedirect(route('dashboard.categories.index'));
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_cannot_delete_category_with_existing_articles(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        Article::factory()->create(['category_id' => $category->id]);

        $this->actingAs($admin);

        $this->delete(route('dashboard.categories.destroy', $category))
            ->assertRedirect(route('dashboard.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_admin_can_perform_crud_on_tags(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->post(route('dashboard.tags.store'), ['name' => 'Cloud'])
            ->assertRedirect(route('dashboard.tags.index'));

        $tag = Tag::where('slug', 'cloud')->firstOrFail();

        $this->put(route('dashboard.tags.update', $tag), ['name' => 'Cloud Native'])
            ->assertRedirect(route('dashboard.tags.index'));

        $tag->refresh();
        $this->assertSame('cloud-native', $tag->slug);

        $this->delete(route('dashboard.tags.destroy', $tag))
            ->assertRedirect(route('dashboard.tags.index'));
        $this->assertDatabaseMissing('tags', ['id' => $tag->id]);
    }
}
