<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
        <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-8RXD4G76DC"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-8RXD4G76DC');
    </script>
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4319041024421539"
         crossorigin="anonymous"></script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ScoraNews — Independent Journalism & Analysis | scoranews.com')</title>
    <meta name="description" content="@yield('meta_description', 'ScoraNews (scoranews.com) delivers breaking news, deep reporting, and independent analysis across world affairs, technology, business, science, culture, and sports.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="alternate" type="application/rss+xml" title="ScoraNews RSS Feed" href="{{ route('news.feed') }}">

    @stack('meta')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,500;0,6..72,700;0,6..72,800;1,6..72,500&display=swap" rel="stylesheet">

    <script>
        (() => {
            const saved = localStorage.getItem('scoranews-theme');
            if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 text-stone-900 dark:bg-stone-950 dark:text-stone-100 antialiased min-h-screen flex flex-col">

    {{-- Top Breaking News Bar --}}
    @if(isset($breakingHeadlines) && $breakingHeadlines->isNotEmpty())
        <div class="bg-red-700 text-white text-xs sm:text-sm border-b border-red-800 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 flex items-center h-9 gap-3">
                <span class="shrink-0 inline-flex items-center gap-1.5 font-bold uppercase tracking-wider text-[11px] bg-stone-950/30 px-2 py-0.5 rounded">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-300 animate-pulse"></span>
                    Breaking
                </span>
                <div class="overflow-hidden flex-1 relative">
                    <div class="ticker-track gap-10">
                        @foreach($breakingHeadlines as $item)
                            <a href="{{ route('news.show', $item) }}" class="hover:underline whitespace-nowrap font-medium">
                                {{ $item->title }}
                            </a>
                        @endforeach
                        @foreach($breakingHeadlines as $item)
                            <a href="{{ route('news.show', $item) }}" class="hover:underline whitespace-nowrap font-medium" aria-hidden="true">
                                {{ $item->title }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Utility Masthead Bar --}}
    <header class="bg-white dark:bg-stone-900 border-b border-stone-200 dark:border-stone-800 sticky top-0 z-40">
        <div class="border-b border-stone-100 dark:border-stone-800/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2 flex items-center justify-between text-xs text-stone-500 dark:text-stone-400">
                <div class="flex items-center gap-4">
                    <span class="font-medium text-stone-700 dark:text-stone-300">{{ now()->format('l, F j, Y') }}</span>
                    <span class="hidden sm:inline text-stone-300 dark:text-stone-700">|</span>
                    <span class="hidden sm:inline tracking-wide uppercase text-[11px]">scoranews.com — Global Edition</span>
                </div>
                <div class="flex items-center gap-3">
                                   <a href="{{ route('news.feed') }}" class="hover:text-stone-900 dark:hover:text-white transition" title="RSS Feed">RSS</a>
                 @auth
                     <span class="text-stone-300 dark:text-stone-700">|</span>
                     <a href="{{ route('admin.dashboard') }}" class="font-semibold text-red-700 dark:text-red-400 hover:underline">
                         Newsroom ({{ auth()->user()->name }})
                     </a>
                 @endauth
                    <button id="theme-toggle" type="button" aria-label="Toggle dark mode"
                        class="p-1.5 rounded-md border border-stone-200 dark:border-stone-700 hover:bg-stone-100 dark:hover:bg-stone-800 transition cursor-pointer">
                        <svg class="w-3.5 h-3.5 block dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z"/>
                        </svg>
                        <svg class="w-3.5 h-3.5 hidden dark:block text-amber-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Brand + Search --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <button id="mobile-menu-toggle" type="button" aria-label="Open menu"
                    class="md:hidden p-2 rounded-lg border border-stone-200 dark:border-stone-700 text-stone-700 dark:text-stone-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <a href="{{ route('home') }}" class="group flex items-baseline gap-2">
                    <span class="font-serif text-3xl sm:text-4xl font-extrabold tracking-tight text-stone-950 dark:text-white">
                        Scora<span class="text-red-600">News</span>
                    </span>
                    <span class="hidden lg:inline text-[11px] font-semibold uppercase tracking-[0.22em] text-stone-400 dark:text-stone-500">
                        .com
                    </span>
                </a>
            </div>

            <form action="{{ route('news.search') }}" method="GET" class="hidden sm:flex items-center w-full max-w-xs lg:max-w-sm">
                <div class="relative w-full">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search stories, topics..."
                        class="w-full pl-9 pr-3 py-1.5 text-sm rounded-full border border-stone-300 dark:border-stone-700 bg-stone-50 dark:bg-stone-800 text-stone-900 dark:text-stone-100 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-red-600/40 focus:border-red-600">
                    <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                    </svg>
                </div>
            </form>
        </div>

        {{-- Category Navigation --}}
        <nav class="hidden md:block border-t border-stone-200 dark:border-stone-800 bg-stone-50/70 dark:bg-stone-900/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 flex items-center justify-between h-11 text-sm font-medium">
                <div class="flex items-center gap-6 overflow-x-auto">
                    <a href="{{ route('home') }}"
                       class="py-2.5 border-b-2 transition whitespace-nowrap {{ request()->routeIs('home') ? 'border-red-600 text-red-700 dark:text-red-400 font-semibold' : 'border-transparent text-stone-700 dark:text-stone-300 hover:text-stone-950 dark:hover:text-white' }}">
                        Front Page
                    </a>
                    @foreach($navCategories ?? [] as $cat)
                        <a href="{{ route('news.category', $cat) }}"
                           class="py-2.5 border-b-2 transition whitespace-nowrap {{ request()->is('category/' . $cat->slug) ? 'border-red-600 text-red-700 dark:text-red-400 font-semibold' : 'border-transparent text-stone-700 dark:text-stone-300 hover:text-stone-950 dark:hover:text-white' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
                <div class="flex items-center gap-5 text-xs uppercase tracking-wider text-stone-500 dark:text-stone-400">
                    <a href="{{ route('news.about') }}" class="hover:text-stone-900 dark:hover:text-white transition">About</a>
                    <a href="{{ route('news.contact') }}" class="hover:text-stone-900 dark:hover:text-white transition">Newsroom Tips</a>
                </div>
            </div>
        </nav>

        {{-- Mobile Menu Drawer --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-stone-200 dark:border-stone-800 bg-white dark:bg-stone-900 px-4 py-4 space-y-3">
            <form action="{{ route('news.search') }}" method="GET">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search ScoraNews..."
                    class="w-full px-3 py-2 text-sm rounded-lg border border-stone-300 dark:border-stone-700 bg-stone-50 dark:bg-stone-800">
            </form>
            <div class="grid grid-cols-2 gap-2 text-sm font-medium">
                <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-800">Front Page</a>
                @foreach($navCategories ?? [] as $cat)
                    <a href="{{ route('news.category', $cat) }}" class="px-3 py-2 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-800">{{ $cat->name }}</a>
                @endforeach
                <a href="{{ route('news.about') }}" class="px-3 py-2 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-800">About</a>
                <a href="{{ route('news.contact') }}" class="px-3 py-2 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-800">Contact</a>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Newsletter & Editorial Footer --}}
    <footer class="bg-stone-950 text-stone-300 mt-16 border-t border-stone-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12 grid grid-cols-1 lg:grid-cols-12 gap-10 border-b border-stone-800">
            <div class="lg:col-span-5 space-y-3">
                <a href="{{ route('home') }}" class="font-serif text-3xl font-extrabold text-white tracking-tight">
                    Scora<span class="text-red-500">News</span>
                </a>
                <p class="text-sm text-stone-400 max-w-md leading-relaxed">
                    Independent digital journalism and editorial commentary published daily at <strong class="text-stone-200">scoranews.com</strong>. Covering global affairs, technology, markets, science, culture, and sports with clarity.
                </p>
            </div>
            <div class="lg:col-span-3 space-y-2.5 text-sm">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-stone-400">Sections</h3>
                <ul class="grid grid-cols-2 gap-y-2 gap-x-4">
                    @foreach($navCategories ?? [] as $cat)
                        <li>
                            <a href="{{ route('news.category', $cat) }}" class="hover:text-white transition">{{ $cat->name }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="lg:col-span-4 space-y-3">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-stone-400">ScoraNews Morning Briefing</h3>
                <p class="text-sm text-stone-400">Get the day's top dispatches delivered straight to your inbox.</p>
                @if(session('newsletter_status'))
                    <div class="text-xs bg-emerald-950/70 border border-emerald-700 text-emerald-200 px-3 py-2 rounded-lg">
                        {{ session('newsletter_status') }}
                    </div>
                @endif
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="email" name="email" required placeholder="you@example.com"
                        class="flex-1 px-3.5 py-2 text-sm rounded-lg bg-stone-900 border border-stone-700 text-white placeholder-stone-500 focus:outline-none focus:border-red-500">
                    <button type="submit"
                        class="px-4 py-2 text-sm font-semibold rounded-lg bg-red-600 hover:bg-red-500 text-white transition cursor-pointer">
                        Subscribe
                    </button>
                </form>
                @error('email')
                    <p class="text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-stone-500">
            <p>&copy; {{ date('Y') }} ScoraNews (scoranews.com). All rights reserved.</p>
            <div class="flex items-center gap-5">
                <a href="{{ route('news.about') }}" class="hover:text-stone-300">Editorial Masthead</a>
                <a href="{{ route('news.contact') }}" class="hover:text-stone-300">Send a News Tip</a>
                <a href="{{ route('news.feed') }}" class="hover:text-stone-300">RSS Feed</a>
                <a href="{{ route('news.sitemap') }}" class="hover:text-stone-300">Sitemap</a>
            </div>
        </div>
    </footer>
</body>
</html>
