@extends('layouts.app')

@section('title', $category->name . ' News — ScoraNews')
@section('meta_description', $category->description ?? $category->name . ' news and analysis on ScoraNews.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-8">
    <header class="border-b-2 border-stone-900 dark:border-stone-200 pb-5 space-y-2">
        <div class="flex items-center gap-3">
            <span class="w-3.5 h-3.5 rounded-full" style="background-color: {{ $category->color }};"></span>
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-stone-500">Section</span>
        </div>
        <h1 class="font-serif text-4xl font-extrabold text-stone-950 dark:text-white">{{ $category->name }}</h1>
        @if($category->description)
            <p class="text-stone-600 dark:text-stone-400 max-w-2xl">{{ $category->description }}</p>
        @endif
    </header>

    @if($articles->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($articles as $article)
                <x-article-card :article="$article" />
            @endforeach
        </div>
        <div>{{ $articles->links() }}</div>
    @else
        <div class="bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-2xl p-10 text-center">
            <p class="text-stone-600 dark:text-stone-400">No stories published in {{ $category->name }} yet.</p>
        </div>
    @endif
</div>
@endsection
