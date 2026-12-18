@extends('layouts.admin')

@section('title', 'Articles')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl font-extrabold text-stone-950">Articles</h1>
            <p class="text-sm text-stone-500">Publish, draft, feature, or remove news stories.</p>
        </div>
        <a href="{{ route('admin.articles.create') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white text-sm font-semibold">
            + Create Article
        </a>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.articles.index') }}"
          class="bg-white border border-stone-200 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-4 gap-3">
        <input type="search" name="q" value="{{ $search }}" placeholder="Filter by title..."
            class="px-3.5 py-2 text-sm rounded-xl border border-stone-300 focus:outline-none focus:border-red-600">

        <select name="category_id" class="px-3.5 py-2 text-sm rounded-xl border border-stone-300 bg-white">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected((string)$categoryId === (string)$cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>

        <select name="status" class="px-3.5 py-2 text-sm rounded-xl border border-stone-300 bg-white">
            <option value="">All Statuses</option>
            <option value="published" @selected($status === 'published')>Published</option>
            <option value="draft" @selected($status === 'draft')>Draft</option>
        </select>

        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 text-sm font-semibold rounded-xl bg-stone-950 text-white cursor-pointer">
                Filter
            </button>
            <a href="{{ route('admin.articles.index') }}" class="px-3 py-2 text-sm rounded-xl border border-stone-300 hover:bg-stone-50">
                Reset
            </a>
        </div>
    </form>

    {{-- Table --}}
    <div class="bg-white border border-stone-200 rounded-2xl overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase tracking-wider text-stone-500">
                <tr>
                    <th class="px-5 py-3.5">Article</th>
                    <th class="px-5 py-3.5">Category</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Views</th>
                    <th class="px-5 py-3.5">Published</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($articles as $article)
                    <tr class="hover:bg-stone-50/70">
                        <td class="px-5 py-4 max-w-md">
                            <div class="font-semibold text-stone-950 line-clamp-1">{{ $article->title }}</div>
                            <div class="text-xs text-stone-400 mt-0.5 flex items-center gap-2">
                                <span>By {{ $article->author->name }}</span>
                                @if($article->is_featured)
                                    <span class="px-1.5 py-0.5 bg-indigo-50 text-indigo-700 rounded font-medium">Featured</span>
                                @endif
                                @if($article->is_breaking)
                                    <span class="px-1.5 py-0.5 bg-red-50 text-red-700 rounded font-medium">Breaking</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="text-xs font-bold uppercase tracking-wider px-2 py-0.5 rounded"
                                  style="background-color: {{ $article->category->color }}18; color: {{ $article->category->color }};">
                                {{ $article->category->name }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $article->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ ucfirst($article->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-stone-600">{{ number_format($article->views_count) }}</td>
                        <td class="px-5 py-4 text-xs text-stone-500">
                            {{ $article->published_at?->format('M j, Y H:i') ?? '—' }}
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('news.show', $article) }}" target="_blank" class="text-xs font-medium text-stone-500 hover:text-stone-900">View</a>
                            <a href="{{ route('admin.articles.edit', $article) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Delete this article permanently?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-stone-500">No articles match your filters.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $articles->links() }}</div>
</div>
@endsection
