@extends('layouts.app')

@section('title', $user->name . ' — ScoraNews Author')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-8">
    <header class="bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-2xl p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center gap-5">
        <div class="w-16 h-16 shrink-0 rounded-full bg-red-700 text-white font-bold text-xl flex items-center justify-center">
            {{ $user->initials }}
        </div>
        <div class="space-y-1">
            <span class="text-xs font-bold uppercase tracking-wider text-red-600">{{ $user->title ?? 'ScoraNews Author' }}</span>
            <h1 class="font-serif text-3xl font-extrabold text-stone-950 dark:text-white">{{ $user->name }}</h1>
            @if($user->bio)
                <p class="text-sm text-stone-600 dark:text-stone-400 max-w-2xl">{{ $user->bio }}</p>
            @endif
        </div>
    </header>

    @if($articles->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($articles as $article)
                <x-article-card :article="$article" />
            @endforeach
        </div>
        <div>{{ $articles->links() }}</div>
    @else
        <p class="text-stone-500">No published stories from this author yet.</p>
    @endif
</div>
@endsection
