@extends('layouts.app')

@section('title', 'Contact the Newsroom — ScoraNews')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-12 space-y-8">
    <header class="space-y-2">
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-red-600">Newsroom Desk</span>
        <h1 class="font-serif text-4xl font-extrabold text-stone-950 dark:text-white">Contact ScoraNews</h1>
        <p class="text-stone-600 dark:text-stone-400">
            Have a story tip, correction, or press inquiry for <strong>scoranews.com</strong>? Reach our editorial desk below.
        </p>
    </header>

    @if(session('contact_status'))
        <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 text-sm">
            {{ session('contact_status') }}
        </div>
    @endif

    <form action="{{ route('news.contact.submit') }}" method="POST"
          class="bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-2xl p-6 sm:p-8 space-y-5">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Your Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-stone-300 dark:border-stone-700 bg-stone-50 dark:bg-stone-800 focus:outline-none focus:border-red-600">
                @error('name')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-stone-300 dark:border-stone-700 bg-stone-50 dark:bg-stone-800 focus:outline-none focus:border-red-600">
                @error('email')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Subject</label>
            <input type="text" name="subject" value="{{ old('subject') }}" required
                class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-stone-300 dark:border-stone-700 bg-stone-50 dark:bg-stone-800 focus:outline-none focus:border-red-600">
            @error('subject')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Message</label>
            <textarea name="message" rows="5" required
                class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-stone-300 dark:border-stone-700 bg-stone-50 dark:bg-stone-800 focus:outline-none focus:border-red-600">{{ old('message') }}</textarea>
            @error('message')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>
        <button type="submit"
            class="px-6 py-2.5 text-sm font-semibold rounded-xl bg-red-600 hover:bg-red-500 text-white transition cursor-pointer">
            Send to Newsroom
        </button>
    </form>
</div>
@endsection
