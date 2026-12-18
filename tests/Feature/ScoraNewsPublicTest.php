<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Subscriber;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScoraNewsPublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_seeded_news_and_branding(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Scora')
            ->assertSee('scoranews.com')
            ->assertSee('Inside the Global Race to Rewire Power Grids for an AI-Heavy Decade');
    }

    public function test_article_detail_page_displays_content_and_increments_views(): void
    {
        $this->seed();
        $article = Article::where('slug', 'global-race-rewire-power-grids-ai-decade')->firstOrFail();
        $initialViews = $article->views_count;

        $response = $this->get(route('news.show', $article));

        $response->assertOk()
            ->assertSee($article->title)
            ->assertSee('The New Baseload Reality');

        $this->assertSame($initialViews + 1, $article->fresh()->views_count);
    }

    public function test_draft_article_is_hidden_from_public_visitors(): void
    {
        $this->seed();
        $category = Category::firstOrFail();
        $author = User::firstOrFail();

        $draft = Article::create([
            'category_id' => $category->id,
            'user_id' => $author->id,
            'title' => 'Secret Draft Report',
            'excerpt' => 'Should not appear to public guests.',
            'content' => 'Detailed draft body content that is still in editing.',
            'status' => 'draft',
        ]);

        $this->get(route('news.show', $draft))->assertNotFound();
    }

    public function test_category_tag_author_and_search_pages_work(): void
    {
        $this->seed();
        $category = Category::where('slug', 'technology')->firstOrFail();
        $tag = Tag::where('slug', 'ai')->firstOrFail();
        $author = User::where('email', 'marcus@scoranews.com')->firstOrFail();

        $this->get(route('news.category', $category))
            ->assertOk()
            ->assertSee($category->name);

        $this->get(route('news.tag', $tag))
            ->assertOk()
            ->assertSee('#' . $tag->name);

        $this->get(route('news.author', $author))
            ->assertOk()
            ->assertSee($author->name);

        $this->get(route('news.search', ['q' => 'Power Grids']))
            ->assertOk()
            ->assertSee('Inside the Global Race to Rewire Power Grids for an AI-Heavy Decade');
    }

    public function test_reader_can_post_comment_and_subscribe_to_newsletter(): void
    {
        $this->seed();
        $article = Article::published()->firstOrFail();

        $this->post(route('news.comments.store', $article), [
            'author_name' => 'Samira Patel',
            'author_email' => 'samira@example.com',
            'body' => 'Very clear reporting on infrastructure timelines.',
        ])->assertRedirect();

        $this->assertDatabaseHas('comments', [
            'article_id' => $article->id,
            'author_name' => 'Samira Patel',
        ]);

        $this->post(route('newsletter.subscribe'), [
            'email' => 'subscriber@example.com',
        ])->assertRedirect();

        $this->assertDatabaseHas('subscribers', [
            'email' => 'subscriber@example.com',
            'is_active' => true,
        ]);
    }

    public function test_rss_feed_and_sitemap_return_valid_xml(): void
    {
        $this->seed();

        $this->get(route('news.feed'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/rss+xml; charset=utf-8')
            ->assertSee('<rss version="2.0"', false)
            ->assertSee('ScoraNews');

        $this->get(route('news.sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
            ->assertSee('<urlset', false);
    }
}
