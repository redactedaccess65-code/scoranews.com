@extends('layouts.admin')

@section('title', $isEditing ? 'Edit Article' : 'Create Article')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.articles.index') }}" class="text-xs font-semibold text-stone-500 hover:text-stone-900">&larr; Back to Articles</a>
            <h1 class="font-serif text-3xl font-extrabold text-stone-950 mt-1">
                {{ $isEditing ? 'Edit Article' : 'Publish New Story' }}
            </h1>
        </div>
        @if($isEditing)
            <a href="{{ route('news.show', $article) }}" target="_blank"
               class="px-3.5 py-2 rounded-xl border border-stone-300 bg-white text-xs font-semibold hover:bg-stone-50">
                Preview Story &nearr;
            </a>
        @endif
    </div>

    <form action="{{ $isEditing ? route('admin.articles.update', $article) : route('admin.articles.store') }}"
          method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        @csrf
        @if($isEditing)
            @method('PUT')
        @endif

        {{-- Main Editor --}}
        <div class="lg:col-span-8 bg-white border border-stone-200 rounded-2xl p-6 space-y-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Headline</label>
                <input type="text" name="title" value="{{ old('title', $article->title) }}" required
                    placeholder="Write a sharp, factual headline..."
                    class="w-full px-4 py-2.5 text-base font-semibold rounded-xl border border-stone-300 focus:outline-none focus:border-red-600">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">URL Slug (optional)</label>
                <input type="text" name="slug" value="{{ old('slug', $article->slug) }}"
                    placeholder="auto-generated-from-headline"
                    class="w-full px-4 py-2 text-sm rounded-xl border border-stone-300 bg-stone-50 focus:outline-none focus:border-red-600">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Deck / Excerpt</label>
                <textarea name="excerpt" rows="2" required placeholder="1-2 sentence summary shown on the homepage and social previews..."
                    class="w-full px-4 py-2.5 text-sm rounded-xl border border-stone-300 focus:outline-none focus:border-red-600">{{ old('excerpt', $article->excerpt) }}</textarea>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500">Article Body (Markdown supported)</label>
                    <span class="text-[11px] text-stone-400">Use ## for subheadings, &gt; for quotes, **bold**</span>
                </div>
                <textarea name="content" rows="16" required placeholder="Write your full news dispatch or blog post..."
                    class="w-full px-4 py-3 text-sm font-mono rounded-xl border border-stone-300 focus:outline-none focus:border-red-600">{{ old('content', $article->content) }}</textarea>
            </div>
        </div>

        {{-- Publishing Sidebar --}}
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white border border-stone-200 rounded-2xl p-6 space-y-4">
                <h2 class="font-serif text-lg font-bold border-b border-stone-100 pb-2">Publishing</h2>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Status</label>
                    <select name="status" class="w-full px-3.5 py-2 text-sm rounded-xl border border-stone-300 bg-white">
                        <option value="published" @selected(old('status', $article->status) === 'published')>Published</option>
                        <option value="draft" @selected(old('status', $article->status) === 'draft')>Draft</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Category</label>
                    <select name="category_id" required class="w-full px-3.5 py-2 text-sm rounded-xl border border-stone-300 bg-white">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected((int)old('category_id', $article->category_id) === $cat->id)>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Publish Date & Time</label>
                    <input type="datetime-local" name="published_at"
                        value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}"
                        class="w-full px-3.5 py-2 text-sm rounded-xl border border-stone-300">
                </div>

                <div class="space-y-2 pt-1">
                    <label class="flex items-center gap-2.5 text-sm">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $article->is_featured))
                            class="rounded border-stone-300 text-red-600 focus:ring-red-600">
                        <span>Feature on Front Page</span>
                    </label>
                    <label class="flex items-center gap-2.5 text-sm">
                        <input type="checkbox" name="is_breaking" value="1" @checked(old('is_breaking', $article->is_breaking))
                            class="rounded border-stone-300 text-red-600 focus:ring-red-600">
                        <span>Breaking News Ticker</span>
                    </label>
                </div>

                <button type="submit"
                    class="w-full py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white text-sm font-semibold transition cursor-pointer">
                    {{ $isEditing ? 'Save Changes' : 'Publish Story' }}
                </button>
            </div>

            <div class="bg-white border border-stone-200 rounded-2xl p-6 space-y-4">
                <h2 class="font-serif text-lg font-bold border-b border-stone-100 pb-2">Media & Tags</h2>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Upload Cover Image</label>
                    <input type="file" name="featured_image_file" accept="image/*"
                        class="w-full text-xs text-stone-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-stone-100 file:font-semibold hover:file:bg-stone-200">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Or Image Path / URL</label>
                    <input type="text" name="featured_image" value="{{ old('featured_image', $article->featured_image) }}"
                        placeholder="images/articles/world.svg"
                        class="w-full px-3.5 py-2 text-xs rounded-xl border border-stone-300">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Image Caption</label>
                    <input type="text" name="image_caption" value="{{ old('image_caption', $article->image_caption) }}"
                        placeholder="Photo / illustration credit..."
                        class="w-full px-3.5 py-2 text-xs rounded-xl border border-stone-300">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Tags (comma separated)</label>
                    <input type="text" name="tags_input" value="{{ old('tags_input', $tagsInput) }}"
                        placeholder="AI, Geopolitics, Markets"
                        class="w-full px-3.5 py-2 text-sm rounded-xl border border-stone-300">
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
