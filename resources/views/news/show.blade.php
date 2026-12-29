@extends('layouts.app')

@section('title', $article->title . ' — ScoraNews')
@section('meta_description', $article->excerpt)

@push('meta')
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $article->title }}">
    <meta property="og:description" content="{{ $article->excerpt }}">
    <meta property="og:image" content="{{ $article->image_url }}">
    <meta property="og:url" content="{{ route('news.show', $article) }}">
    <meta property="og:site_name" content="ScoraNews">
    <meta name="twitter:card" content="summary_large_image">
    <script type="application/ld+json">
        {!! json_encode([
              chr(64) . 'context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'headline' => $article->title,
            'description' => $article->excerpt,
            'image' => [$article->image_url],
            'datePublished' => $article->published_at?->toIso8601String(),
            'dateModified' => $article->updated_at?->toIso8601String(),
            'author' => [[
                '@type' => 'Person',
                'name' => $article->author->name,
            ]],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'ScoraNews',
                'url' => 'https://scoranews.com',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 py-10">
    {{-- Breadcrumb & Category --}}
    <div class="flex flex-wrap items-center gap-3 text-xs mb-5">
        <a href="{{ route('home') }}" class="text-stone-500 hover:text-stone-900 dark:hover:text-white">Home</a>
        <span class="text-stone-300 dark:text-stone-700">/</span>
        <a href="{{ route('news.category', $article->category) }}"
           class="font-bold uppercase tracking-wider px-2.5 py-0.5 rounded"
           style="background-color: {{ $article->category->color }}18; color: {{ $article->category->color }};">
            {{ $article->category->name }}
        </a>
        @if($article->status !== 'published')
            <span class="bg-amber-100 text-amber-900 font-bold uppercase tracking-wider px-2 py-0.5 rounded">Draft Preview</span>
        @endif
    </div>

    {{-- Headline & Excerpt --}}
    <header class="space-y-5">
        <h1 class="font-serif text-3xl sm:text-5xl font-extrabold leading-[1.12] tracking-tight text-stone-950 dark:text-white">
            {{ $article->title }}
        </h1>

        <p class="text-lg sm:text-xl text-stone-600 dark:text-stone-300 leading-relaxed">
            {{ $article->excerpt }}
        </p>

        {{-- Byline & Share Bar --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 py-4 border-y border-stone-200 dark:border-stone-800">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-full bg-stone-900 dark:bg-stone-700 text-white font-bold text-sm flex items-center justify-center">
                    {{ $article->author->initials }}
                </div>
                <div>
                    <a href="{{ route('news.author', $article->author) }}" class="font-semibold text-stone-950 dark:text-white hover:underline">
                        {{ $article->author->name }}
                    </a>
                    <div class="text-xs text-stone-500 dark:text-stone-400 flex flex-wrap items-center gap-2">
                        <span>{{ $article->author->title ?? 'ScoraNews Correspondent' }}</span>
                        <span>&middot;</span>
                        <time datetime="{{ $article->published_at?->toIso8601String() }}">
                            {{ $article->published_at?->format('F j, Y \a\t g:i A') ?? 'Unpublished' }}
                        </time>
                        <span>&middot;</span>
                        <span>{{ $article->reading_time }} min read</span>
                        <span>&middot;</span>
                        <span>{{ number_format($article->views_count) }} views</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2 text-xs font-medium">
                <button id="copy-article-link" type="button"
                    class="px-3 py-1.5 rounded-lg border border-stone-200 dark:border-stone-700 hover:bg-stone-100 dark:hover:bg-stone-800 transition cursor-pointer">
                    <span data-copy-label>Copy Link</span>
                </button>
                <a target="_blank" rel="noopener noreferrer"
                   href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(route('news.show', $article)) }}"
                   class="px-3 py-1.5 rounded-lg border border-stone-200 dark:border-stone-700 hover:bg-stone-100 dark:hover:bg-stone-800 transition">
                    Share on X
                </a>
            </div>
        </div>
    </header>

    {{-- Featured Media --}}
    <figure class="my-8">
        <div class="rounded-2xl overflow-hidden bg-stone-200 dark:bg-stone-800 border border-stone-200 dark:border-stone-800">
            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full max-h-[520px] object-cover">
        </div>
        @if($article->image_caption)
            <figcaption class="mt-2.5 text-xs sm:text-sm text-stone-500 dark:text-stone-400 italic">
                {{ $article->image_caption }}
            </figcaption>
        @endif
    </figure>

    {{-- Article Body --}}
    <div class="prose-editorial">
        {!! $article->formatted_content !!}
    </div>

    {{-- Tags --}}
    @if($article->tags->isNotEmpty())
        <div class="mt-10 pt-6 border-t border-stone-200 dark:border-stone-800 flex flex-wrap items-center gap-2">
            <span class="text-xs font-bold uppercase tracking-wider text-stone-400 mr-1">Topics:</span>
            @foreach($article->tags as $tag)
                <a href="{{ route('news.tag', $tag) }}"
                   class="text-xs font-medium px-3 py-1 rounded-full bg-stone-100 dark:bg-stone-800 text-stone-700 dark:text-stone-300 hover:bg-red-600 hover:text-white transition">
                    #{{ $tag->name }}
                </a>
            @endforeach
        </div>
    @endif

    {{-- Author Bio Box --}}
    <div class="mt-10 p-6 rounded-2xl bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 flex items-start gap-4">
        <div class="w-14 h-14 shrink-0 rounded-full bg-red-700 text-white font-bold text-lg flex items-center justify-center">
            {{ $article->author->initials }}
        </div>
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">About the Author</p>
            <a href="{{ route('news.author', $article->author) }}" class="font-serif text-xl font-bold text-stone-950 dark:text-white hover:underline">
                {{ $article->author->name }}
            </a>
            <p class="text-sm text-stone-600 dark:text-stone-400 mt-1">
                {{ $article->author->bio ?: 'Staff journalist and contributor at ScoraNews (scoranews.com).' }}
            </p>
        </div>
    </div>

    {{-- Reader Comments --}}
    <section id="comments" class="mt-14 pt-8 border-t border-stone-200 dark:border-stone-800 space-y-8">
        <div>
            <h2 class="font-serif text-2xl font-bold text-stone-950 dark:text-white">
                Reader Discussion ({{ $article->approvedComments->count() }})
            </h2>
            <p class="text-sm text-stone-500 dark:text-stone-400">Thoughtful commentary on this dispatch.</p>
        </div>

        @if(session('comment_status'))
            <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 text-sm">
                {{ session('comment_status') }}
            </div>
        @endif

        <form action="{{ route('news.comments.store', $article) }}" method="POST"
              class="bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-2xl p-6 space-y-4">
            @csrf
            <input type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="author_name" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Name</label>
                    <input id="author_name" type="text" name="author_name" value="{{ old('author_name') }}" required
                        class="w-full px-3.5 py-2 text-sm rounded-lg border border-stone-300 dark:border-stone-700 bg-stone-50 dark:bg-stone-800 focus:outline-none focus:border-red-600">
                    @error('author_name')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="author_email" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Email (not published)</label>
                    <input id="author_email" type="email" name="author_email" value="{{ old('author_email') }}" required
                        class="w-full px-3.5 py-2 text-sm rounded-lg border border-stone-300 dark:border-stone-700 bg-stone-50 dark:bg-stone-800 focus:outline-none focus:border-red-600">
                    @error('author_email')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label for="body" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Comment</label>
                <textarea id="body" name="body" rows="3" required placeholder="Share your perspective..."
                    class="w-full px-3.5 py-2 text-sm rounded-lg border border-stone-300 dark:border-stone-700 bg-stone-50 dark:bg-stone-800 focus:outline-none focus:border-red-600">{{ old('body') }}</textarea>
                @error('body')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <button type="submit"
                class="px-5 py-2.5 text-sm font-semibold rounded-lg bg-stone-950 dark:bg-red-600 text-white hover:bg-stone-800 dark:hover:bg-red-500 transition cursor-pointer">
                Post Comment
            </button>
        </form>

        <div class="space-y-4">
            @forelse($article->approvedComments as $comment)
                <div class="p-5 rounded-xl bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800">
                    <div class="flex items-center justify-between text-xs text-stone-500 dark:text-stone-400 mb-2">
                        <span class="font-bold text-stone-900 dark:text-stone-100 text-sm">{{ $comment->author_name }}</span>
                        <time>{{ $comment->created_at->diffForHumans() }}</time>
                    </div>
                    <p class="text-sm text-stone-700 dark:text-stone-300 leading-relaxed whitespace-pre-line">{{ $comment->body }}</p>
                </div>
            @empty
                <p class="text-sm text-stone-500">No comments yet. Start the conversation above.</p>
            @endforelse
        </div>
    </section>
</article>

{{-- Related Stories --}}
@if($relatedArticles->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 pt-8 pb-4 border-t border-stone-200 dark:border-stone-800 space-y-6">
    <h2 class="font-serif text-2xl font-bold text-stone-950 dark:text-white">
        More in {{ $article->category->name }}
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($relatedArticles as $related)
            <x-article-card :article="$related" />
        @endforeach
    </div>
</section>
@endif
@endsection
