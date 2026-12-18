@extends('layouts.admin')

@section('title', 'Newsroom Overview')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl font-extrabold text-stone-950">Welcome back, {{ auth()->user()->name }}</h1>
            <p class="text-sm text-stone-500">Manage stories, sections, reader comments, and subscribers for scoranews.com.</p>
        </div>
        <a href="{{ route('admin.articles.create') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-stone-950 hover:bg-stone-800 text-white text-sm font-semibold">
            Write New Story
        </a>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-stone-200 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Published Stories</p>
            <p class="font-serif text-3xl font-extrabold text-stone-950 mt-1">{{ $stats['published_articles'] }}</p>
            <p class="text-xs text-stone-500 mt-1">{{ $stats['draft_articles'] }} drafts waiting</p>
        </div>
        <div class="bg-white border border-stone-200 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Total Reads</p>
            <p class="font-serif text-3xl font-extrabold text-stone-950 mt-1">{{ number_format($stats['total_views']) }}</p>
            <p class="text-xs text-stone-500 mt-1">Across {{ $stats['total_articles'] }} total articles</p>
        </div>
        <div class="bg-white border border-stone-200 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Reader Comments</p>
            <p class="font-serif text-3xl font-extrabold text-stone-950 mt-1">{{ $stats['comments_count'] }}</p>
            <p class="text-xs text-stone-500 mt-1">Across {{ $stats['categories_count'] }} sections</p>
        </div>
        <div class="bg-white border border-stone-200 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Subscribers</p>
            <p class="font-serif text-3xl font-extrabold text-stone-950 mt-1">{{ $stats['subscribers_count'] }}</p>
            <p class="text-xs text-stone-500 mt-1">Daily briefing signups</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Recent Articles --}}
        <div class="lg:col-span-7 bg-white border border-stone-200 rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-stone-200 flex items-center justify-between">
                <h2 class="font-serif text-lg font-bold">Recent Articles</h2>
                <a href="{{ route('admin.articles.index') }}" class="text-xs font-semibold text-red-600 hover:underline">Manage All &rarr;</a>
            </div>
            <div class="divide-y divide-stone-100">
                @foreach($recentArticles as $article)
                    <div class="px-6 py-4 flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 text-[11px] font-semibold uppercase">
                                <span class="px-2 py-0.5 rounded {{ $article->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $article->status }}
                                </span>
                                <span style="color: {{ $article->category->color }};">{{ $article->category->name }}</span>
                                @if($article->is_breaking)
                                    <span class="text-red-600">• Breaking</span>
                                @endif
                            </div>
                            <a href="{{ route('admin.articles.edit', $article) }}" class="font-semibold text-stone-900 hover:text-red-600 line-clamp-1 mt-1">
                                {{ $article->title }}
                            </a>
                            <p class="text-xs text-stone-400 mt-0.5">
                                {{ $article->author->name }} &middot; {{ number_format($article->views_count) }} views
                            </p>
                        </div>
                        <a href="{{ route('admin.articles.edit', $article) }}" class="shrink-0 text-xs font-semibold px-3 py-1.5 rounded-lg border border-stone-200 hover:bg-stone-50">
                            Edit
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Recent Comments --}}
        <div class="lg:col-span-5 bg-white border border-stone-200 rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-stone-200 flex items-center justify-between">
                <h2 class="font-serif text-lg font-bold">Latest Comments</h2>
                <a href="{{ route('admin.comments.index') }}" class="text-xs font-semibold text-red-600 hover:underline">Moderate &rarr;</a>
            </div>
            <div class="divide-y divide-stone-100">
                @forelse($recentComments as $comment)
                    <div class="px-6 py-4 space-y-1">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-stone-900">{{ $comment->author_name }}</span>
                            <span class="text-stone-400">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm text-stone-600 line-clamp-2">{{ $comment->body }}</p>
                        @if($comment->article)
                            <p class="text-xs text-stone-400 truncate">On: {{ $comment->article->title }}</p>
                        @endif
                    </div>
                @empty
                    <p class="px-6 py-8 text-sm text-stone-500">No comments yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
