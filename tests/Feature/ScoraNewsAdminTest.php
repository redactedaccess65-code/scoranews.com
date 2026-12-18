<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScoraNewsAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_non_editorial_user_is_forbidden_from_admin(): void
    {
        $reader = User::factory()->create(['role' => 'subscriber']);

        $this->actingAs($reader)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_editor_can_create_update_and_delete_article(): void
    {
        $this->seed();
        $editor = User::where('email', 'editor@scoranews.com')->firstOrFail();
        $category = Category::where('slug', 'world')->firstOrFail();

        $this->actingAs($editor)
            ->post(route('admin.articles.store'), [
                'title' => 'ScoraNews Launches Regional Climate Desk',
                'category_id' => $category->id,
                'excerpt' => 'Expanding investigative reporting across coastal cities and energy transitions.',
                'content' => 'Full dispatch body with enough detail to exceed minimum validation length cleanly.',
                'status' => 'published',
                'is_featured' => '1',
                'tags_input' => 'Climate, Journalism',
            ])
            ->assertRedirect(route('admin.articles.index'));

        $article = Article::where('title', 'ScoraNews Launches Regional Climate Desk')->firstOrFail();
        $this->assertTrue($article->tags()->where('name', 'Climate')->exists());

        $this->actingAs($editor)
            ->put(route('admin.articles.update', $article), [
                'title' => 'ScoraNews Expands Regional Climate Desk',
                'slug' => $article->slug,
                'category_id' => $category->id,
                'excerpt' => 'Updated summary for the expanded desk.',
                'content' => 'Updated dispatch body with plenty of detail for verification.',
                'status' => 'published',
                'tags_input' => 'Climate',
            ])
            ->assertRedirect(route('admin.articles.index'));

        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'title' => 'ScoraNews Expands Regional Climate Desk',
        ]);

        $this->actingAs($editor)
            ->delete(route('admin.articles.destroy', $article))
            ->assertRedirect(route('admin.articles.index'));

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_editor_can_manage_categories_and_moderate_comments(): void
    {
        $this->seed();
        $editor = User::where('email', 'editor@scoranews.com')->firstOrFail();

        $this->actingAs($editor)
            ->post(route('admin.categories.store'), [
                'name' => 'Opinion',
                'color' => '#0284C7',
                'description' => 'Columns and editorials.',
                'sort_order' => 7,
                'is_featured' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('categories', ['slug' => 'opinion']);

        $comment = Comment::firstOrFail();
        $initialApproval = $comment->is_approved;

        $this->actingAs($editor)
            ->patch(route('admin.comments.toggle', $comment))
            ->assertRedirect();

        $this->assertSame(! $initialApproval, $comment->fresh()->is_approved);
    }
}
