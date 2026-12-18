@props(['article'])

<article class="group bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-xl overflow-hidden shadow-xs hover:shadow-md transition flex flex-col">
    <a href="{{ route('news.show', $article) }}" class="block aspect-[16/10] overflow-hidden bg-stone-200 dark:bg-stone-800">
        <img src="{{ $article->image_url }}" alt="{{ $article->title }}"
             class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-300">
    </a>
    <div class="p-5 flex-1 flex flex-col">
        <div class="flex items-center justify-between gap-2 mb-2.5">
            <a href="{{ route('news.category', $article->category) }}"
               class="text-[11px] font-bold uppercase tracking-wider px-2 py-0.5 rounded"
               style="background-color: {{ $article->category->color }}18; color: {{ $article->category->color }};">
                {{ $article->category->name }}
            </a>
            <span class="text-xs text-stone-400">{{ $article->reading_time }} min read</span>
        </div>

        <h3 class="font-serif text-xl font-bold leading-snug text-stone-950 dark:text-stone-50 group-hover:text-red-700 dark:group-hover:text-red-400 transition">
            <a href="{{ route('news.show', $article) }}">{{ $article->title }}</a>
        </h3>

        <p class="mt-2.5 text-sm text-stone-600 dark:text-stone-400 line-clamp-3 flex-1">
            {{ $article->excerpt }}
        </p>

        <div class="mt-4 pt-3 border-t border-stone-100 dark:border-stone-800 flex items-center justify-between text-xs text-stone-500 dark:text-stone-400">
            <a href="{{ route('news.author', $article->author) }}" class="font-medium hover:text-stone-900 dark:hover:text-white">
                {{ $article->author->name }}
            </a>
            <time datetime="{{ $article->published_at?->toIso8601String() }}">
                {{ $article->published_at?->format('M j, Y') }}
            </time>
        </div>
    </div>
</article>
