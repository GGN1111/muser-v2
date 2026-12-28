<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muser Admin - @yield('title', 'Dashboard')</title>
    <link rel="icon" href="/images/muser-mark.svg?v=2" type="image/svg+xml">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-['Segoe_UI',_sans-serif] bg-[#14181c] text-slate-300 min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-[#171b1f] border-r border-white/5 flex flex-col shrink-0">
        <div class="h-16 flex items-center px-6 border-b border-white/5">
            <a href="/admin" class="flex items-center gap-2.5 text-xl font-bold text-white">
                <img src="/images/muser-mark.svg?v=2" alt="" width="32" height="32"><span><span class="text-[#e8b647]">mus</span>er</span> <span class="text-slate-400 font-medium">Admin</span>
            </a>
        </div>

        <nav class="flex-grow px-3 py-6 space-y-1">
            <a href="/admin"
                class="flex items-center px-3 py-2.5 rounded-md text-sm font-medium {{ request()->is('admin') ? 'bg-[#1c2228] text-white' : 'text-slate-400 hover:bg-[#1c2228] hover:text-white' }} transition">
                Dashboard
            </a>
            <a href="/admin/albums"
                class="flex items-center px-3 py-2.5 rounded-md text-sm font-medium {{ request()->is('admin/albums*') ? 'bg-[#1c2228] text-white' : 'text-slate-400 hover:bg-[#1c2228] hover:text-white' }} transition">
                Manage Albums
            </a>
            <a href="/admin/songs"
                class="flex items-center px-3 py-2.5 rounded-md text-sm font-medium {{ request()->is('admin/songs*') ? 'bg-[#1c2228] text-white' : 'text-slate-400 hover:bg-[#1c2228] hover:text-white' }} transition">
                Manage Songs
            </a>
            <a href="/admin/artists"
                class="flex items-center px-3 py-2.5 rounded-md text-sm font-medium {{ request()->is('admin/artists*') ? 'bg-[#1c2228] text-white' : 'text-slate-400 hover:bg-[#1c2228] hover:text-white' }} transition">
                Manage Artists
            </a>
            <a href="/admin/genres"
                class="flex items-center px-3 py-2.5 rounded-md text-sm font-medium {{ request()->is('admin/genres*') ? 'bg-[#1c2228] text-white' : 'text-slate-400 hover:bg-[#1c2228] hover:text-white' }} transition">
                Manage Genres
            </a>
            <a href="/admin/users"
                class="flex items-center px-3 py-2.5 rounded-md text-sm font-medium {{ request()->is('admin/users*') ? 'bg-[#1c2228] text-white' : 'text-slate-400 hover:bg-[#1c2228] hover:text-white' }} transition">
                Manage Users
            </a>
            <a href="/admin/messages"
                class="flex items-center px-3 py-2.5 rounded-md text-sm font-medium {{ request()->is('admin/messages') ? 'bg-[#1c2228] text-white' : 'text-slate-400 hover:bg-[#1c2228] hover:text-white' }} transition">
                Messages
            </a>
        </nav>

        <div class="px-3 py-6 border-t border-white/5 space-y-1">
            <a href="/"
                class="flex items-center px-3 py-2.5 rounded-md text-sm font-medium text-slate-500 hover:bg-[#1c2228] hover:text-[#e8b647] transition">
                Back to Public Site
            </a>

            <form method="POST" action="/logout">
                @csrf
                <button type="submit"
                    class="w-full flex items-center px-3 py-2.5 rounded-md text-sm font-medium text-slate-500 hover:bg-[#1c2228] hover:text-red-500 transition">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-grow flex flex-col min-w-0">
        @yield('content')
    </main>

</body>
</html>
