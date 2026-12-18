@extends('layouts.admin')

@section('title', 'Comment Moderation')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="font-serif text-3xl font-extrabold text-stone-950">Reader Comments</h1>
        <p class="text-sm text-stone-500">Approve, hide, or delete comments posted on ScoraNews articles.</p>
    </div>

    <div class="bg-white border border-stone-200 rounded-2xl divide-y divide-stone-100">
        @forelse($comments as $comment)
            <div class="p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="font-bold text-stone-950 text-sm">{{ $comment->author_name }}</span>
                        <span class="text-stone-400">({{ $comment->author_email }})</span>
                        <span class="px-2 py-0.5 rounded-full font-semibold {{ $comment->is_approved ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' }}">
                            {{ $comment->is_approved ? 'Visible' : 'Hidden' }}
                        </span>
                        <span class="text-stone-400">&middot; {{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-stone-700 leading-relaxed">{{ $comment->body }}</p>
                    @if($comment->article)
                        <p class="text-xs text-stone-400">
                            Article: <a href="{{ route('news.show', $comment->article) }}" target="_blank" class="text-indigo-600 hover:underline">{{ $comment->article->title }}</a>
                        </p>
                    @endif
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <form action="{{ route('admin.comments.toggle', $comment) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-stone-300 hover:bg-stone-50 cursor-pointer">
                            {{ $comment->is_approved ? 'Hide' : 'Approve' }}
                        </button>
                    </form>
                    <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST"
                          onsubmit="return confirm('Delete this comment?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-red-50 text-red-700 hover:bg-red-100 cursor-pointer">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="p-8 text-center text-stone-500">No reader comments yet.</p>
        @endforelse
    </div>

    <div>{{ $comments->links() }}</div>
</div>
@endsection
