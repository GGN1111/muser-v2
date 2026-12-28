<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muser - @yield('title', 'Home')</title>
    <link rel="icon" href="/images/muser-mark.svg?v=3" type="image/svg+xml">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-['Segoe_UI',_sans-serif] bg-[#14181c] text-slate-300 min-h-screen flex flex-col">

    <!-- Navigation -->
    <nav class="bg-[#1c2228] border-b border-white/5 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-y-2 min-h-16">
            <a href="/" class="flex items-center gap-2.5 text-2xl font-bold text-white" aria-label="Muser home">
                <img src="/images/muser-mark.svg?v=3" alt="" width="36" height="36"><span><span class="text-[#e8b647]">mus</span>er</span>
            </a>
            <form action="/search" role="search" class="hidden lg:block">
                <input type="search" name="q" maxlength="100" required aria-label="Search albums, songs and artists" placeholder="Search"
                    class="w-40 bg-[#14181c] border border-white/10 text-sm text-slate-200 rounded-md px-3 py-1.5 [color-scheme:dark] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#e8b647]">
            </form>
            <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm font-medium">
                <a href="/search" class="lg:hidden {{ request()->is('search') ? 'text-white' : 'text-slate-300' }} hover:text-[#e8b647] transition">Search</a>
                <a href="/albums" class="{{ request()->is('albums') ? 'text-white' : 'text-slate-300' }} hover:text-[#e8b647] transition">Albums</a>
                <a href="/songs" class="{{ request()->is('songs') ? 'text-white' : 'text-slate-300' }} hover:text-[#e8b647] transition">Songs</a>
                <a href="/artists" class="{{ request()->is('artists*') ? 'text-white' : 'text-slate-300' }} hover:text-[#e8b647] transition">Artists</a>
                <a href="/genres" class="{{ request()->is('genres*') ? 'text-white' : 'text-slate-300' }} hover:text-[#e8b647] transition">Genres</a>
                <a href="/lists" class="{{ request()->is('lists') ? 'text-white' : 'text-slate-300' }} hover:text-[#e8b647] transition">Lists</a>
                <a href="/services" class="{{ request()->is('services') ? 'text-white' : 'text-slate-300' }} hover:text-[#e8b647] transition">Services</a>
                @auth
                    @if (auth()->user()->is_admin)
                        <a href="/admin" class="text-slate-300 hover:text-[#e8b647] transition">Admin</a>
                    @endif
                    <a href="/dashboard" class="{{ request()->is('dashboard') ? 'text-white' : 'text-slate-300' }} hover:text-[#e8b647] transition">{{ '@'.auth()->user()->username }}</a>
                    <form method="POST" action="/logout" class="inline">
                        @csrf
                        <button type="submit" class="text-slate-500 hover:text-red-500 transition">Log out</button>
                    </form>
                @else
                    <a href="/login" class="bg-[#e8b647] text-[#14181c] font-semibold px-4 py-2 rounded-md hover:bg-[#d4a235] transition">Log in</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow flex flex-col">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#0d1114] border-t border-white/5 py-10">
        <div class="max-w-6xl mx-auto px-4 flex flex-col md:flex-row items-center justify-center gap-6">
            <div class="flex flex-wrap justify-center gap-6 text-sm text-slate-400">
                <a href="/about" class="{{ request()->is('about') ? 'text-[#e8b647]' : '' }} hover:text-[#e8b647] transition">About</a>
                <a href="/team" class="{{ request()->is('team') ? 'text-[#e8b647]' : '' }} hover:text-[#e8b647] transition">Team</a>
                <a href="/contact" class="{{ request()->is('contact') ? 'text-[#e8b647]' : '' }} hover:text-[#e8b647] transition">Contact</a>
            </div>
            <p class="text-xs text-slate-600">&copy; {{ date('Y') }} All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
