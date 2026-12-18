@extends('layouts.app')

@section('title', ($query !== '' ? "Search: {$query}" : 'Search Archive') . ' — ScoraNews')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-8">
    <header class="border-b border-stone-200 dark:border-stone-800 pb-6 space-y-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-red-600">Archive Search</span>
            <h1 class="font-serif text-3xl sm:text-4xl font-extrabold text-stone-950 dark:text-white mt-1">
                @if($query !== '')
                    Results for "{{ $query }}"
                @else
                    Explore ScoraNews Dispatches
                @endif
            </h1>
        </div>
        <form action="{{ route('news.search') }}" method="GET" class="flex gap-2 max-w-xl">
            <input type="search" name="q" value="{{ $query }}" placeholder="Search headlines, topics, or keywords..."
                class="flex-1 px-4 py-2.5 text-sm rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-900 focus:outline-none focus:border-red-600">
            <button type="submit"
                class="px-5 py-2.5 text-sm font-semibold rounded-xl bg-red-600 hover:bg-red-500 text-white transition cursor-pointer">
                Search
            </button>
        </form>
    </header>

    @if($articles->isNotEmpty())
        <p class="text-sm text-stone-500 dark:text-stone-400">
            Showing {{ $articles->firstItem() }}–{{ $articles->lastItem() }} of {{ $articles->total() }} stories
        </p>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($articles as $article)
                <x-article-card :article="$article" />
            @endforeach
        </div>
        <div>{{ $articles->links() }}</div>
    @else
        <div class="bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-2xl p-10 text-center space-y-2">
            <p class="font-serif text-xl font-bold text-stone-900 dark:text-white">No matching articles found</p>
            <p class="text-sm text-stone-500">Try a broader keyword or browse our section pages above.</p>
        </div>
    @endif
</div>
@endsection
