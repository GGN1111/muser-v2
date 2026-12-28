<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muser - @yield('title', 'Home')</title>
    @include('head-assets')
    <noscript><style>#menu { display: flex !important; }</style></noscript>
</head>
<body class="font-sans bg-night text-slate-300 min-h-screen flex flex-col">

    {{-- On the home page the header has no color of its own, so the cover behind it shows through. --}}
    @php($home = request()->is('/'))

    <!-- Navigation. On a phone the links are behind the menu button. -->
    <nav class="{{ $home ? '' : 'bg-night border-b border-white/10' }} relative z-50">
        <div class="max-w-6xl mx-auto px-4 py-2.5 flex flex-wrap items-center gap-x-6 min-h-16">
            <a href="/" class="flex items-center gap-2.5 text-2xl font-extrabold text-white" aria-label="Muser home">
                <img src="/images/muser-mark.svg?v=3" alt="" width="36" height="36"><span><span class="text-gold">mus</span>er</span>
            </a>
            <button type="button" id="menu-toggle" aria-expanded="false" aria-controls="menu" aria-label="Menu"
                class="lg:hidden ml-auto w-11 h-11 flex items-center justify-center rounded-md text-slate-200 hover:text-gold">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <div id="menu" class="max-lg:hidden flex flex-col lg:flex-row lg:items-center gap-x-5 w-full lg:w-auto lg:flex-1 text-sm font-bold max-lg:py-3">
                <form action="/search" role="search" class="max-lg:mb-2 lg:mr-auto">
                    <input type="search" name="q" maxlength="100" required aria-label="Search albums, songs and artists" placeholder="Search"
                        class="w-full lg:w-44 bg-panel border border-white/10 text-sm font-normal text-slate-200 rounded-full px-4 py-2 lg:py-1.5 [color-scheme:dark] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-gold">
                </form>
                @foreach (['songs' => 'Songs', 'albums' => 'Albums', 'artists' => 'Artists', 'genres' => 'Genres', 'lists' => 'Lists'] as $path => $label)
                    <a href="/{{ $path }}" class="py-2.5 lg:py-1 {{ request()->is($path, "{$path}/*") ? 'text-gold' : 'text-slate-300' }} hover:text-gold">{{ $label }}</a>
                @endforeach
                @auth
                    @if (auth()->user()->is_admin)
                        <a href="/admin" class="py-2.5 lg:py-1 text-slate-300 hover:text-gold">Admin</a>
                    @endif
                    <a href="/dashboard" class="flex items-center gap-2 py-2.5 lg:py-1 {{ request()->is('dashboard') ? 'text-gold' : 'text-white' }} hover:text-gold"><x-avatar :user="auth()->user()" class="w-7 h-7 text-xs"/>{{ '@'.auth()->user()->username }}</a>
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit" class="py-2.5 lg:py-1 text-slate-300 hover:text-red-400">Log out</button>
                    </form>
                @else
                    <a href="/login" class="bg-gold text-night text-center px-4 py-2 max-lg:mt-2 rounded-md hover:bg-gold-dark">Log in</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow flex flex-col">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-deep border-t border-white/5 py-8">
        <div class="max-w-6xl mx-auto px-4 flex flex-col md:flex-row items-center justify-center gap-x-6 gap-y-3 text-sm text-slate-400">
            @foreach (['about' => 'About', 'team' => 'Team', 'contact' => 'Contact'] as $path => $label)
                <a href="/{{ $path }}" class="{{ request()->is($path) ? 'text-gold' : '' }} hover:text-gold">{{ $label }}</a>
            @endforeach
            <p class="text-xs">&copy; {{ date('Y') }} Muser. All rights reserved.</p>
        </div>
        <p class="max-w-6xl mx-auto px-4 mt-3 text-center text-xs text-slate-400">All artists, songs, albums and pictures belong to their respective owners.</p>
    </footer>

</body>
</html>
