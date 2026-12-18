<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Subscriber;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function home(): View
    {
        $featuredArticles = Article::with(['category', 'author'])
            ->published()
            ->featured()
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        if ($featuredArticles->isEmpty()) {
            $featuredArticles = Article::with(['category', 'author'])
                ->published()
                ->orderByDesc('published_at')
                ->take(4)
                ->get();
        }

        $leadArticle = $featuredArticles->first();
        $secondaryFeatured = $featuredArticles->slice(1, 3);
        $excludedIds = $featuredArticles->pluck('id')->all();

        $latestArticles = Article::with(['category', 'author'])
            ->published()
            ->when(! empty($excludedIds), fn ($q) => $q->whereNotIn('id', $excludedIds))
            ->orderByDesc('published_at')
            ->paginate(6);

        $trendingArticles = Article::with(['category', 'author'])
            ->published()
            ->orderByDesc('views_count')
            ->take(5)
            ->get();

        $spotlightCategories = Category::query()
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->with(['publishedArticles' => fn ($q) => $q->with('author')->take(3)])
            ->take(4)
            ->get()
            ->filter(fn (Category $cat) => $cat->publishedArticles->isNotEmpty());

        return view('news.home', compact(
            'leadArticle',
            'secondaryFeatured',
            'latestArticles',
            'trendingArticles',
            'spotlightCategories'
        ));
    }

    public function show(Request $request, Article $article): View
    {
        $isPublished = $article->status === 'published'
            && $article->published_at !== null
            && $article->published_at->lte(now());

        if (! $isPublished && ! ($request->user() && $request->user()->isAdmin())) {
            abort(404);
        }

        if ($isPublished) {
            $viewed = $request->session()->get('viewed_articles', []);
            if (! in_array($article->id, $viewed, true)) {
                $article->increment('views_count');
                $viewed[] = $article->id;
                $request->session()->put('viewed_articles', array_slice($viewed, -100));
            }
        }

        $article->load(['category', 'author', 'tags', 'approvedComments']);

        $relatedArticles = Article::with(['category', 'author'])
            ->published()
            ->where('id', '!=', $article->id)
            ->where('category_id', $article->category_id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('news.show', compact('article', 'relatedArticles'));
    }

    public function category(Category $category): View
    {
        $articles = $category->publishedArticles()
            ->with(['category', 'author'])
            ->paginate(9);

        return view('news.category', compact('category', 'articles'));
    }

    public function tag(Tag $tag): View
    {
        $articles = $tag->articles()
            ->with(['category', 'author'])
            ->published()
            ->orderByDesc('published_at')
            ->paginate(9);

        return view('news.tag', compact('tag', 'articles'));
    }

    public function author(User $user): View
    {
        $articles = $user->articles()
            ->with(['category', 'author'])
            ->published()
            ->orderByDesc('published_at')
            ->paginate(9);

        return view('news.author', compact('user', 'articles'));
    }

    public function search(Request $request): View
    {
        $query = trim((string) $request->input('q', ''));

        $articles = Article::with(['category', 'author'])
            ->published()
            ->when($query !== '', function ($builder) use ($query) {
                $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $query) . '%';
                $builder->where(function ($sub) use ($like) {
                    $sub->where('title', 'like', $like)
                        ->orWhere('excerpt', 'like', $like)
                        ->orWhere('content', 'like', $like);
                });
            })
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('news.search', compact('query', 'articles'));
    }

    public function storeComment(Request $request, Article $article): RedirectResponse
    {
        if ($article->status !== 'published') {
            abort(404);
        }

        if ($request->filled('website')) {
            return back()->with('comment_status', 'Thank you for your comment.');
        }

        $validated = $request->validate([
            'author_name' => ['required', 'string', 'min:2', 'max:80'],
            'author_email' => ['required', 'email', 'max:120'],
            'body' => ['required', 'string', 'min:5', 'max:1500'],
        ]);

        Comment::create([
            'article_id' => $article->id,
            'author_name' => $validated['author_name'],
            'author_email' => $validated['author_email'],
            'body' => $validated['body'],
            'is_approved' => true,
        ]);

        return redirect()
            ->route('news.show', $article)
            ->withFragment('comments')
            ->with('comment_status', 'Your comment has been published.');
    }

    public function subscribe(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
        ]);

        Subscriber::updateOrCreate(
            ['email' => strtolower($validated['email'])],
            ['is_active' => true, 'subscribed_at' => now()]
        );

        return back()->with('newsletter_status', 'Welcome to ScoraNews Daily! You are subscribed.');
    }

    public function about(): View
    {
        $authors = User::query()
            ->withCount(['articles' => fn ($q) => $q->published()])
            ->orderBy('id')
            ->get();

        return view('news.about', compact('authors'));
    }

    public function contact(): View
    {
        return view('news.contact');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        Log::info('ScoraNews contact tip received', [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
        ]);

        return back()->with('contact_status', 'Your message has been sent to the ScoraNews newsroom.');
    }

    public function feed(): Response
    {
        $articles = Article::with(['category', 'author'])
            ->published()
            ->orderByDesc('published_at')
            ->take(25)
            ->get();

        return response()
            ->view('news.feed', compact('articles'))
            ->header('Content-Type', 'application/rss+xml; charset=utf-8');
    }

    public function sitemap(): Response
    {
        $categories = Category::orderBy('sort_order')->get();
        $articles = Article::published()->orderByDesc('published_at')->get();

        return response()
            ->view('news.sitemap', compact('categories', 'articles'))
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }
}
