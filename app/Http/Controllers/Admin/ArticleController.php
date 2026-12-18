<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->input('status');
        $categoryId = $request->input('category_id');
        $search = trim((string) $request->input('q', ''));

        $articles = Article::with(['category', 'author'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->latest('updated_at')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('sort_order')->get();

        return view('admin.articles.index', compact('articles', 'categories', 'status', 'categoryId', 'search'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('sort_order')->get();
        $article = new Article([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return view('admin.articles.form', [
            'article' => $article,
            'categories' => $categories,
            'tagsInput' => '',
            'isEditing' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateArticle($request);

        $imagePath = $this->resolveImage($request, $validated['featured_image'] ?? null);

        $article = Article::create([
            'category_id' => $validated['category_id'],
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => ! empty($validated['slug'])
                ? Str::slug($validated['slug'])
                : Article::generateUniqueSlug($validated['title']),
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'featured_image' => $imagePath,
            'image_caption' => $validated['image_caption'] ?? null,
            'status' => $validated['status'],
            'is_featured' => $request->boolean('is_featured'),
            'is_breaking' => $request->boolean('is_breaking'),
            'published_at' => $validated['status'] === 'published'
                ? ($validated['published_at'] ?? now())
                : ($validated['published_at'] ?? null),
        ]);

        $this->syncTags($article, $validated['tags_input'] ?? '');

        return redirect()
            ->route('admin.articles.index')
            ->with('status', "Article \"{$article->title}\" created.");
    }

    public function edit(Article $article): View
    {
        $categories = Category::orderBy('sort_order')->get();
        $tagsInput = $article->tags()->pluck('name')->implode(', ');

        return view('admin.articles.form', [
            'article' => $article,
            'categories' => $categories,
            'tagsInput' => $tagsInput,
            'isEditing' => true,
        ]);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $validated = $this->validateArticle($request, $article->id);

        $imagePath = $this->resolveImage(
            $request,
            $validated['featured_image'] ?? $article->featured_image,
            $article->featured_image
        );

        $article->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => ! empty($validated['slug'])
                ? Str::slug($validated['slug'])
                : Article::generateUniqueSlug($validated['title'], $article->id),
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'featured_image' => $imagePath,
            'image_caption' => $validated['image_caption'] ?? null,
            'status' => $validated['status'],
            'is_featured' => $request->boolean('is_featured'),
            'is_breaking' => $request->boolean('is_breaking'),
            'published_at' => $validated['status'] === 'published'
                ? ($validated['published_at'] ?? $article->published_at ?? now())
                : ($validated['published_at'] ?? $article->published_at),
        ]);

        $this->syncTags($article, $validated['tags_input'] ?? '');

        return redirect()
            ->route('admin.articles.index')
            ->with('status', "Article \"{$article->title}\" updated.");
    }

    public function destroy(Article $article): RedirectResponse
    {
        if ($article->featured_image && Str::startsWith($article->featured_image, 'articles/')) {
            Storage::disk('public')->delete($article->featured_image);
        }

        $title = $article->title;
        $article->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('status', "Article \"{$title}\" deleted.");
    }

    private function validateArticle(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'min:4', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', Rule::unique('articles', 'slug')->ignore($ignoreId)],
            'category_id' => ['required', 'exists:categories,id'],
            'excerpt' => ['required', 'string', 'min:10', 'max:600'],
            'content' => ['required', 'string', 'min:20'],
            'featured_image' => ['nullable', 'string', 'max:500'],
            'featured_image_file' => ['nullable', 'image', 'max:4096'],
            'image_caption' => ['nullable', 'string', 'max:250'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
            'tags_input' => ['nullable', 'string', 'max:300'],
        ]);
    }

    private function resolveImage(Request $request, ?string $fallbackPath, ?string $previousPath = null): ?string
    {
        if ($request->hasFile('featured_image_file')) {
            if ($previousPath && Str::startsWith($previousPath, 'articles/')) {
                Storage::disk('public')->delete($previousPath);
            }

            return $request->file('featured_image_file')->store('articles', 'public');
        }

        return $fallbackPath ?: null;
    }

    private function syncTags(Article $article, string $tagsInput): void
    {
        $names = collect(explode(',', $tagsInput))
            ->map(fn (string $tag) => trim($tag))
            ->filter()
            ->unique(fn (string $tag) => mb_strtolower($tag));

        $tagIds = $names->map(function (string $name) {
            $slug = Str::slug($name);
            if ($slug === '') {
                return null;
            }

            return Tag::firstOrCreate(['slug' => $slug], ['name' => $name])->id;
        })->filter()->all();

        $article->tags()->sync($tagIds);
    }
}
