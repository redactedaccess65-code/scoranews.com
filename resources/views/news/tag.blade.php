@extends('layouts.app')

@section('title', '#' . $tag->name . ' — ScoraNews')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-8">
    <header class="border-b-2 border-stone-900 dark:border-stone-200 pb-5 space-y-1">
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-red-600">Topic Tag</span>
        <h1 class="font-serif text-4xl font-extrabold text-stone-950 dark:text-white">#{{ $tag->name }}</h1>
    </header>

    @if($articles->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($articles as $article)
                <x-article-card :article="$article" />
            @endforeach
        </div>
        <div>{{ $articles->links() }}</div>
    @else
        <p class="text-stone-500">No published stories with this tag yet.</p>
    @endif
</div>
@endsection
