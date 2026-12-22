@extends('layouts.app')

@section('title', 'Newsroom Sign In — ScoraNews')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-2xl p-8 shadow-sm space-y-6">
        <div class="text-center space-y-1">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-red-600">Editorial Portal</span>
            <h1 class="font-serif text-3xl font-extrabold text-stone-950 dark:text-white">ScoraNews CMS</h1>
            <p class="text-sm text-stone-500">Sign in to publish and manage stories on scoranews.com</p>
        </div>

        @if (session('status'))
            <div class="px-4 py-3 text-sm rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-stone-300 dark:border-stone-700 bg-stone-50 dark:bg-stone-800 focus:outline-none focus:border-red-600">
                @error('email')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Password</label>
                <input id="password" type="password" name="password" required
                    class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-stone-300 dark:border-stone-700 bg-stone-50 dark:bg-stone-800 focus:outline-none focus:border-red-600">
            </div>
            <div class="flex items-center justify-between gap-2 text-sm">
                <label class="flex items-center gap-2 text-stone-600 dark:text-stone-400">
                    <input type="checkbox" name="remember" class="rounded border-stone-300 text-red-600 focus:ring-red-600">
                    Keep me signed in
                </label>
                <a href="{{ route('password.request') }}" class="font-medium text-red-600 hover:text-red-500 transition">
                    Forgot password?
                </a>
            </div>
            <button type="submit"
                class="w-full py-2.5 text-sm font-semibold rounded-xl bg-red-600 hover:bg-red-500 text-white transition cursor-pointer">
                Sign In to Newsroom
            </button>
        </form>
    </div>
</div>
@endsection
