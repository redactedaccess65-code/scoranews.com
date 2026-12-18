@extends('layouts.app')

@section('title', 'About ScoraNews — scoranews.com')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-12 space-y-12">
    <header class="space-y-4 border-b border-stone-200 dark:border-stone-800 pb-8">
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-red-600">Editorial Mission</span>
        <h1 class="font-serif text-4xl sm:text-5xl font-extrabold text-stone-950 dark:text-white">
            Independent Journalism Built for Clarity
        </h1>
        <p class="text-lg text-stone-600 dark:text-stone-300 leading-relaxed max-w-3xl">
            <strong class="text-stone-950 dark:text-white">ScoraNews (scoranews.com)</strong> is an independent news and blogging publication covering global affairs, technology, business, science, culture, and sports—written for readers who value verified reporting over noise.
        </p>
    </header>

    <section class="space-y-6">
        <h2 class="font-serif text-2xl font-bold text-stone-950 dark:text-white">Newsroom & Contributors</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($authors as $author)
                <div class="bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-2xl p-6 space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-stone-900 dark:bg-red-700 text-white font-bold flex items-center justify-center">
                            {{ $author->initials }}
                        </div>
                        <div>
                            <a href="{{ route('news.author', $author) }}" class="font-serif text-lg font-bold text-stone-950 dark:text-white hover:underline">
                                {{ $author->name }}
                            </a>
                            <p class="text-xs text-red-600 font-semibold">{{ $author->title ?? 'Staff Writer' }}</p>
                        </div>
                    </div>
                    <p class="text-sm text-stone-600 dark:text-stone-400 leading-relaxed">
                        {{ $author->bio ?? 'Contributing journalist at ScoraNews.' }}
                    </p>
                    <p class="text-xs text-stone-400">{{ $author->articles_count }} published articles</p>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
