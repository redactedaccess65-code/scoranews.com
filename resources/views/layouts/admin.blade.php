<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Newsroom CMS') — ScoraNews</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:opsz,wght@6..72,700;6..72,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 text-stone-900 antialiased min-h-screen flex flex-col">

    <header class="bg-stone-950 text-white border-b border-stone-800 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-15 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="font-serif text-2xl font-extrabold tracking-tight">
                    Scora<span class="text-red-500">News</span>
                    <span class="font-sans text-[11px] uppercase tracking-widest text-stone-400 ml-1.5 font-semibold">CMS</span>
                </a>
                <nav class="hidden md:flex items-center gap-1 text-sm">
                    <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-stone-800 text-white font-semibold' : 'text-stone-300 hover:text-white hover:bg-stone-900' }}">Overview</a>
                    <a href="{{ route('admin.articles.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.articles.*') ? 'bg-stone-800 text-white font-semibold' : 'text-stone-300 hover:text-white hover:bg-stone-900' }}">Articles</a>
                    <a href="{{ route('admin.categories.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-stone-800 text-white font-semibold' : 'text-stone-300 hover:text-white hover:bg-stone-900' }}">Categories</a>
                    <a href="{{ route('admin.comments.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.comments.*') ? 'bg-stone-800 text-white font-semibold' : 'text-stone-300 hover:text-white hover:bg-stone-900' }}">Comments</a>
                    <a href="{{ route('admin.subscribers.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.subscribers.*') ? 'bg-stone-800 text-white font-semibold' : 'text-stone-300 hover:text-white hover:bg-stone-900' }}">Subscribers</a>
                </nav>
            </div>

            <div class="flex items-center gap-3 text-xs sm:text-sm">
                <a href="{{ route('admin.articles.create') }}"
                   class="px-3.5 py-1.5 rounded-lg bg-red-600 hover:bg-red-500 text-white font-semibold transition">
                    + New Article
                </a>
                <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline text-stone-300 hover:text-white">
                    View Site &nearr;
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-stone-700 text-stone-300 hover:text-white hover:border-stone-500 cursor-pointer">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
        {{-- Mobile Nav --}}
        <nav class="md:hidden border-t border-stone-800 px-4 py-2 flex gap-2 overflow-x-auto text-xs">
            <a href="{{ route('admin.dashboard') }}" class="px-2.5 py-1 rounded bg-stone-900 whitespace-nowrap">Overview</a>
            <a href="{{ route('admin.articles.index') }}" class="px-2.5 py-1 rounded bg-stone-900 whitespace-nowrap">Articles</a>
            <a href="{{ route('admin.categories.index') }}" class="px-2.5 py-1 rounded bg-stone-900 whitespace-nowrap">Categories</a>
            <a href="{{ route('admin.comments.index') }}" class="px-2.5 py-1 rounded bg-stone-900 whitespace-nowrap">Comments</a>
            <a href="{{ route('admin.subscribers.index') }}" class="px-2.5 py-1 rounded bg-stone-900 whitespace-nowrap">Subscribers</a>
        </nav>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-8 space-y-6">
        @if(session('status'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm space-y-1">
                <p class="font-semibold">Please fix the following errors:</p>
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
