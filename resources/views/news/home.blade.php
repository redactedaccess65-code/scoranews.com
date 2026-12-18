@extends('layouts.app')

@section('title', 'ScoraNews — Breaking News, Reporting & Analysis | scoranews.com')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-14">

    {{-- Hero Editorial Grid --}}
    @if($leadArticle)
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Lead Story --}}
        <div class="lg:col-span-7">
            <article class="group bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-2xl overflow-hidden shadow-xs hover:shadow-lg transition h-full flex flex-col">
                <a href="{{ route('news.show', $leadArticle) }}" class="block aspect-[16/10] overflow-hidden bg-stone-200 dark:bg-stone-800 relative">
                    <img src="{{ $leadArticle->image_url }}" alt="{{ $leadArticle->title }}"
                         class="w-full h-full object-cover group-hover:scale-[1.02] transition duration-500">
                    @if($leadArticle->is_breaking)
                        <span class="absolute top-4 left-4 bg-red-600 text-white text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded shadow">
                            Breaking News
                        </span>
                    @endif
                </a>
                <div class="p-6 sm:p-8 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-3">
                            <a href="{{ route('news.category', $leadArticle->category) }}"
                               class="text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded"
                               style="background-color: {{ $leadArticle->category->color }}18; color: {{ $leadArticle->category->color }};">
                                {{ $leadArticle->category->name }}
                            </a>
                            <span class="text-xs text-stone-500 dark:text-stone-400">
                                {{ $leadArticle->reading_time }} min read
                            </span>
                        </div>

                        <h1 class="font-serif text-3xl sm:text-4xl font-extrabold leading-[1.15] tracking-tight text-stone-950 dark:text-white group-hover:text-red-700 dark:group-hover:text-red-400 transition">
                            <a href="{{ route('news.show', $leadArticle) }}">{{ $leadArticle->title }}</a>
                        </h1>

                        <p class="mt-4 text-base sm:text-lg text-stone-600 dark:text-stone-300 leading-relaxed">
                            {{ $leadArticle->excerpt }}
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-stone-100 dark:border-stone-800 flex items-center justify-between text-sm text-stone-500 dark:text-stone-400">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-full bg-stone-900 dark:bg-stone-700 text-white text-xs font-bold flex items-center justify-center">
                                {{ $leadArticle->author->initials }}
                            </span>
                            <div>
                                <a href="{{ route('news.author', $leadArticle->author) }}" class="font-semibold text-stone-900 dark:text-stone-100 hover:underline">
                                    {{ $leadArticle->author->name }}
                                </a>
                                <p class="text-xs text-stone-400">{{ $leadArticle->author->title ?? 'Staff Writer' }}</p>
                            </div>
                        </div>
                        <time class="text-xs" datetime="{{ $leadArticle->published_at?->toIso8601String() }}">
                            {{ $leadArticle->published_at?->diffForHumans() }}
                        </time>
                    </div>
                </div>
            </article>
        </div>

        {{-- Right Column: Secondary Featured + Trending --}}
        <div class="lg:col-span-5 flex flex-col gap-6">
            <div class="bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-2xl p-6 space-y-5">
                <div class="flex items-center justify-between border-b border-stone-200 dark:border-stone-800 pb-3">
                    <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-red-700 dark:text-red-400">Editor's Picks</h2>
                    <span class="text-xs text-stone-400">Featured</span>
                </div>
                <div class="divide-y divide-stone-100 dark:divide-stone-800">
                    @foreach($secondaryFeatured as $story)
                        <article class="py-4 first:pt-0 last:pb-0 flex gap-4 group">
                            <a href="{{ route('news.show', $story) }}" class="shrink-0 w-24 h-20 rounded-lg overflow-hidden bg-stone-200 dark:bg-stone-800">
                                <img src="{{ $story->image_url }}" alt="{{ $story->title }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                            </a>
                            <div class="min-w-0">
                                <a href="{{ route('news.category', $story->category) }}"
                                   class="text-[11px] font-bold uppercase tracking-wider"
                                   style="color: {{ $story->category->color }};">
                                    {{ $story->category->name }}
                                </a>
                                <h3 class="font-serif text-base font-bold leading-snug text-stone-950 dark:text-stone-100 group-hover:text-red-700 dark:group-hover:text-red-400 transition mt-0.5 line-clamp-2">
                                    <a href="{{ route('news.show', $story) }}">{{ $story->title }}</a>
                                </h3>
                                <p class="text-xs text-stone-400 mt-1">
                                    {{ $story->author->name }} &middot; {{ $story->published_at?->diffForHumans() }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            {{-- Most Read / Trending --}}
            <div class="bg-stone-900 dark:bg-stone-900/90 text-stone-100 border border-stone-800 rounded-2xl p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-stone-800 pb-3">
                    <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-amber-400">Most Read on ScoraNews</h2>
                    <span class="text-[11px] text-stone-400">Top Stories</span>
                </div>
                <ol class="space-y-3.5">
                    @foreach($trendingArticles as $idx => $trending)
                        <li class="flex items-start gap-3.5 group">
                            <span class="font-serif text-2xl font-extrabold text-stone-600 group-hover:text-red-500 transition leading-none pt-0.5">
                                0{{ $idx + 1 }}
                            </span>
                            <div class="min-w-0">
                                <a href="{{ route('news.show', $trending) }}"
                                   class="font-serif text-sm font-bold leading-snug text-stone-100 group-hover:text-red-400 transition line-clamp-2">
                                    {{ $trending->title }}
                                </a>
                                <p class="text-[11px] text-stone-400 mt-1">
                                    {{ $trending->category->name }} &middot; {{ number_format($trending->views_count) }} reads
                                </p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>
    @endif

    {{-- Latest Dispatches --}}
    <section class="space-y-6">
        <div class="flex items-end justify-between border-b-2 border-stone-900 dark:border-stone-200 pb-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-red-600">Newsroom Stream</p>
                <h2 class="font-serif text-2xl sm:text-3xl font-extrabold text-stone-950 dark:text-white">Latest Dispatches</h2>
            </div>
            <a href="{{ route('news.search') }}" class="text-sm font-semibold text-red-700 dark:text-red-400 hover:underline">
                Browse Archive &rarr;
            </a>
        </div>

        @if($latestArticles->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($latestArticles as $article)
                    <x-article-card :article="$article" />
                @endforeach
            </div>

            <div class="pt-4">
                {{ $latestArticles->links() }}
            </div>
        @else
            <p class="text-stone-500 py-8">More articles are on the way from the ScoraNews newsroom.</p>
        @endif
    </section>

    {{-- Category Spotlights --}}
    @if($spotlightCategories->isNotEmpty())
        <section class="space-y-10">
            @foreach($spotlightCategories as $cat)
                <div class="space-y-5">
                    <div class="flex items-center justify-between border-b border-stone-200 dark:border-stone-800 pb-3">
                        <div class="flex items-center gap-3">
                            <span class="w-3 h-3 rounded-full" style="background-color: {{ $cat->color }};"></span>
                            <h2 class="font-serif text-2xl font-bold text-stone-950 dark:text-white">{{ $cat->name }}</h2>
                        </div>
                        <a href="{{ route('news.category', $cat) }}" class="text-xs font-bold uppercase tracking-wider text-stone-600 dark:text-stone-300 hover:text-red-600 transition">
                            All {{ $cat->name }} &rarr;
                        </a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($cat->publishedArticles as $article)
                            <article class="bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-xl p-5 hover:border-stone-400 dark:hover:border-stone-600 transition flex flex-col justify-between">
                                <div>
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">
                                        {{ $article->published_at?->format('M j, Y') }} &middot; {{ $article->reading_time }} min
                                    </span>
                                    <h3 class="font-serif text-lg font-bold leading-snug text-stone-950 dark:text-stone-100 mt-1.5 hover:text-red-700 dark:hover:text-red-400 transition">
                                        <a href="{{ route('news.show', $article) }}">{{ $article->title }}</a>
                                    </h3>
                                    <p class="text-sm text-stone-600 dark:text-stone-400 mt-2 line-clamp-2">{{ $article->excerpt }}</p>
                                </div>
                                <p class="text-xs font-medium text-stone-500 dark:text-stone-400 mt-4">By {{ $article->author->name }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </section>
    @endif
</div>
@endsection
