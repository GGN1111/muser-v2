<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muser Admin - @yield('title', 'Dashboard')</title>
    @include('head-assets')
</head>
<body class="font-sans bg-night text-slate-300 min-h-screen flex flex-col lg:flex-row">

    <!-- Sidebar. On a phone it is a bar on top, with the links behind the menu button. -->
    <aside class="lg:w-64 bg-panel max-lg:border-b lg:border-r border-white/5 flex flex-col shrink-0">
        <div class="h-16 flex items-center justify-between px-4 lg:px-6 lg:border-b border-white/5">
            <a href="/admin" class="flex items-center gap-2.5 text-xl font-bold text-white">
                <img src="/images/muser-mark.svg?v=3" alt="" width="32" height="32"><span><span class="text-gold">mus</span>er</span> <span class="text-slate-400 font-medium">Admin</span>
            </a>
            <button type="button" id="menu-toggle" aria-expanded="false" aria-controls="menu" aria-label="Menu"
                class="lg:hidden w-11 h-11 flex items-center justify-center rounded-md text-slate-200 hover:text-gold">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>

        <div id="menu" class="max-lg:hidden flex flex-col flex-grow">
        <nav class="flex-grow px-3 py-3 lg:py-6 space-y-1" aria-label="Admin">
            <a href="/admin"
                class="flex items-center px-3 py-2.5 rounded-md text-sm font-medium {{ request()->is('admin') ? 'bg-raised text-white' : 'text-slate-400 hover:bg-raised hover:text-white' }} transition">
                Dashboard
            </a>
            <a href="/admin/music"
                class="flex items-center px-3 py-2.5 rounded-md text-sm font-medium {{ request()->is('admin/music') ? 'bg-raised text-white' : 'text-slate-400 hover:bg-raised hover:text-white' }} transition">
                Find Music
            </a>
            <a href="/admin/albums"
                class="flex items-center px-3 py-2.5 rounded-md text-sm font-medium {{ request()->is('admin/albums*') ? 'bg-raised text-white' : 'text-slate-400 hover:bg-raised hover:text-white' }} transition">
                Manage Albums
            </a>
            <a href="/admin/songs"
                class="flex items-center px-3 py-2.5 rounded-md text-sm font-medium {{ request()->is('admin/songs*') ? 'bg-raised text-white' : 'text-slate-400 hover:bg-raised hover:text-white' }} transition">
                Manage Songs
            </a>
            <a href="/admin/artists"
                class="flex items-center px-3 py-2.5 rounded-md text-sm font-medium {{ request()->is('admin/artists*') ? 'bg-raised text-white' : 'text-slate-400 hover:bg-raised hover:text-white' }} transition">
                Manage Artists
            </a>
            <a href="/admin/genres"
                class="flex items-center px-3 py-2.5 rounded-md text-sm font-medium {{ request()->is('admin/genres*') ? 'bg-raised text-white' : 'text-slate-400 hover:bg-raised hover:text-white' }} transition">
                Manage Genres
            </a>
            <a href="/admin/users"
                class="flex items-center px-3 py-2.5 rounded-md text-sm font-medium {{ request()->is('admin/users*') ? 'bg-raised text-white' : 'text-slate-400 hover:bg-raised hover:text-white' }} transition">
                Manage Users
            </a>
            <a href="/admin/messages"
                class="flex items-center px-3 py-2.5 rounded-md text-sm font-medium {{ request()->is('admin/messages') ? 'bg-raised text-white' : 'text-slate-400 hover:bg-raised hover:text-white' }} transition">
                Messages
            </a>
        </nav>

        <div class="px-3 py-3 lg:py-6 border-t border-white/5 space-y-1">
            <a href="/"
                class="flex items-center px-3 py-2.5 rounded-md text-sm font-medium text-slate-500 hover:bg-raised hover:text-gold transition">
                Back to Public Site
            </a>

            <form method="POST" action="/logout">
                @csrf
                <button type="submit"
                    class="w-full flex items-center px-3 py-2.5 rounded-md text-sm font-medium text-slate-500 hover:bg-raised hover:text-red-500 transition">
                    Logout
                </button>
            </form>
        </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-grow flex flex-col min-w-0">
        @yield('content')
    </main>

</body>
</html>
