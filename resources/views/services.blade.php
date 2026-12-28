@extends('layout')

@section('title', 'Services')

@section('content')

    <!-- Intro Split -->
    <section class="flex flex-col md:flex-row border-b border-white/5">
        <div class="w-full md:w-1/2 flex items-center px-8 py-24 md:px-16">
            <div class="max-w-lg mx-auto md:mx-0">
                <p class="uppercase tracking-widest text-xs text-[#40bcf4] font-semibold mb-4">
                    What We Offer
                </p>
                <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight text-white">
                    Our Services
                </h1>
                <p class="text-lg text-slate-400">
                    Everything you need to log, rate, and review the albums and tracks you
                    listen to, built for people who take their music seriously.
                </p>
            </div>
        </div>

        <div class="w-full md:w-1/2 bg-gradient-to-br from-[#1c2228] to-[#0d1114] flex items-center justify-center min-h-[320px] md:min-h-0 relative overflow-hidden">
            <div class="absolute inset-0 opacity-40 bg-[radial-gradient(circle_at_70%_30%,#40bcf433,transparent_60%)]"></div>
            <div class="w-2/3 h-2/3 bg-[#1c2228] border border-white/10 rounded-2xl flex items-center justify-center relative z-10">
                <span class="text-slate-400 font-semibold text-lg tracking-wide">Track Library</span>
            </div>
        </div>
    </section>

    <!-- Service 1 -->
    <section class="flex flex-col md:flex-row border-b border-white/5">
        <div class="w-full md:w-1/2 bg-[#171b1f] flex items-center justify-center min-h-[280px]">
            <div class="w-2/3 h-2/3 bg-[#1c2228] border border-white/10 rounded-2xl flex items-center justify-center">
                <span class="text-[#ff8000] font-semibold text-lg">4.5 out of 5</span>
            </div>
        </div>
        <div class="w-full md:w-1/2 flex items-center px-8 py-16 md:px-16">
            <div class="max-w-lg">
                <h2 class="text-2xl md:text-3xl font-bold mb-4 text-white">Album Ratings</h2>
                <p class="text-slate-400">
                    Rate any album on a 5-star scale, keep a personal log of everything you've
                    listened to, and see how your taste compares to the community average.
                </p>
            </div>
        </div>
    </section>

    <!-- Service 2 -->
    <section class="flex flex-col md:flex-row border-b border-white/5">
        <div class="w-full md:w-1/2 flex items-center px-8 py-16 md:px-16 order-2 md:order-1">
            <div class="max-w-lg">
                <h2 class="text-2xl md:text-3xl font-bold mb-4 text-white">Track Reviews</h2>
                <p class="text-slate-400">
                    Write in-depth reviews for individual tracks, highlight standout lyrics, and
                    share your take with fellow listeners.
                </p>
            </div>
        </div>
        <div class="w-full md:w-1/2 bg-[#171b1f] flex items-center justify-center min-h-[280px] order-1 md:order-2">
            <div class="w-2/3 h-2/3 bg-[#1c2228] border border-white/10 rounded-2xl flex items-center justify-center">
                <span class="text-[#40bcf4] font-semibold text-lg">Track Reviews</span>
            </div>
        </div>
    </section>

    <!-- Service 3 -->
    <section class="flex flex-col md:flex-row border-b border-white/5">
        <div class="w-full md:w-1/2 bg-[#171b1f] flex items-center justify-center min-h-[280px]">
            <div class="w-2/3 h-2/3 bg-[#1c2228] border border-white/10 rounded-2xl flex items-center justify-center">
                <span class="text-[#00e054] font-semibold text-lg">Discover</span>
            </div>
        </div>
        <div class="w-full md:w-1/2 flex items-center px-8 py-16 md:px-16">
            <div class="max-w-lg">
                <h2 class="text-2xl md:text-3xl font-bold mb-4 text-white">Artist Discovery</h2>
                <p class="text-slate-400">
                    Get personalized recommendations based on your ratings and explore trending
                    and emerging artists across every genre.
                </p>
            </div>
        </div>
    </section>

    <!-- Service 4 -->
    <section class="flex flex-col md:flex-row border-b border-white/5">
        <div class="w-full md:w-1/2 flex items-center px-8 py-16 md:px-16 order-2 md:order-1">
            <div class="max-w-lg">
                <h2 class="text-2xl md:text-3xl font-bold mb-4 text-white">Listening Stats</h2>
                <p class="text-slate-400">
                    Track your top genres, most-rated artists, and yearly listening trends with
                    simple, easy-to-read stats.
                </p>
            </div>
        </div>
        <div class="w-full md:w-1/2 bg-[#171b1f] flex items-center justify-center min-h-[280px] order-1 md:order-2">
            <div class="w-2/3 h-2/3 bg-[#1c2228] border border-white/10 rounded-2xl flex items-center justify-center">
                <span class="text-[#ff8000] font-semibold text-lg">Your Year in Music</span>
            </div>
        </div>
    </section>

    <!-- Service 5 -->
    <section class="flex flex-col md:flex-row border-b border-white/5">
        <div class="w-full md:w-1/2 bg-[#171b1f] flex items-center justify-center min-h-[280px]">
            <div class="w-2/3 h-2/3 bg-[#1c2228] border border-white/10 rounded-2xl flex items-center justify-center">
                <span class="text-[#40bcf4] font-semibold text-lg">Custom Playlists</span>
            </div>
        </div>
        <div class="w-full md:w-1/2 flex items-center px-8 py-16 md:px-16">
            <div class="max-w-lg">
                <h2 class="text-2xl md:text-3xl font-bold mb-4 text-white">Custom Playlists</h2>
                <p class="text-slate-400">
                    Build and share playlists based on your top-rated tracks, mood, or favorite
                    decades of music.
                </p>
            </div>
        </div>
    </section>

    <!-- Service 6 -->
    <section class="flex flex-col md:flex-row">
        <div class="w-full md:w-1/2 flex items-center px-8 py-16 md:px-16 order-2 md:order-1">
            <div class="max-w-lg">
                <h2 class="text-2xl md:text-3xl font-bold mb-4 text-white">Community Discussions</h2>
                <p class="text-slate-400">
                    Join conversations around new releases, classic albums, and everything in
                    between with other music enthusiasts.
                </p>
            </div>
        </div>
        <div class="w-full md:w-1/2 bg-[#171b1f] flex items-center justify-center min-h-[280px] order-1 md:order-2">
            <div class="w-2/3 h-2/3 bg-[#1c2228] border border-white/10 rounded-2xl flex items-center justify-center">
                <span class="text-[#00e054] font-semibold text-lg">Discussion Threads</span>
            </div>
        </div>
    </section>

@endsection
