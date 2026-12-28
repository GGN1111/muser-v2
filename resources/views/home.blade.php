@extends('layout')

@section('title', 'Home')

@section('content')

    <!-- Hero Split-Screen -->
    <section class="flex flex-col md:flex-row border-b border-white/5">

        <div class="w-full md:w-1/2 flex items-center bg-[#14181c] px-8 py-24 md:px-16">
            <div class="max-w-lg mx-auto md:mx-0">
                <p class="uppercase tracking-widest text-xs text-[#e8b647] font-semibold mb-4">
                    Welcome to Muser
                </p>
                <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight text-white">
                    Log. Rate. Review.
                </h1>
                <p class="text-lg text-slate-400 mb-8">
                    Log, rate, and review the songs you listen to. Muser is the social platform
                    for music lovers to track their listening, discover new artists, and see what
                    the community is spinning right now.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="/songs" class="bg-[#e8b647] text-[#14181c] font-semibold px-6 py-3 rounded-md hover:bg-[#d4a235] transition">
                        Browse Songs
                    </a>
                    <a href="/lists" class="border border-slate-600 text-slate-200 font-semibold px-6 py-3 rounded-md hover:border-[#e8b647] hover:text-[#e8b647] transition">
                        Explore Lists
                    </a>
                </div>
            </div>
        </div>

        <div class="w-full md:w-1/2 bg-gradient-to-br from-[#1c2228] to-[#0d1114] flex items-center justify-center min-h-[360px] md:min-h-0 relative overflow-hidden">
            <div class="absolute inset-0 opacity-40 bg-[radial-gradient(circle_at_30%_30%,#e8b64733,transparent_60%)]"></div>
            <img src="/images/muser-logo.png?v=3" alt="Muser" width="2000" height="2000" class="w-64 md:w-80 h-auto my-12 border border-white/10 rounded-2xl relative z-10">
        </div>

    </section>

    @if ($recommended)
        <!-- Recommended Songs -->
        <section class="max-w-6xl mx-auto px-4 pt-20 w-full">
            <h2 class="text-2xl md:text-3xl font-bold text-white mb-8">Recommended for you</h2>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
                @forelse ($recommended as $song)
                    @include('song-card', ['note' => $song->reason])
                @empty
                    <p class="col-span-full text-sm text-slate-400">
                        Nothing to suggest yet. Rate more <a href="/songs" class="text-[#e8b647] hover:underline">songs</a>
                        and <a href="/albums" class="text-[#e8b647] hover:underline">albums</a> you like, and matches will show up here.
                    </p>
                @endforelse
            </div>
        </section>
    @endif

    <!-- Popular Songs Grid -->
    <section class="max-w-6xl mx-auto px-4 pt-20 w-full">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-white">Popular Songs</h2>
            <a href="/songs" class="text-sm text-[#e8b647] hover:underline">View all</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
            @forelse ($songs as $song)
                @include('song-card', ['note' => null])
            @empty
                <p class="col-span-full text-sm text-slate-500">No songs yet.</p>
            @endforelse
        </div>
    </section>

    <!-- Popular Albums Grid -->
    <section class="max-w-6xl mx-auto px-4 py-20 w-full flex-grow">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-white">Popular Albums</h2>
            <a href="/albums" class="text-sm text-[#e8b647] hover:underline">View all</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
            @forelse ($albums as $album)
                <a href="/albums/{{ $album->id }}" class="group block">
                    <div class="aspect-square bg-[#171b1f] border border-white/10 rounded-lg overflow-hidden mb-2 group-hover:border-[#e8b647] transition">
                        <img
                            src="{{ $album->coverUrl() }}"
                            alt="{{ $album->title }}"
                            class="w-full h-full object-cover"
                        >
                    </div>
                    <p class="text-sm text-slate-200 font-medium truncate">{{ $album->title }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ $album->artist->name }}</p>
                    @if ($album->reviews_count)
                        <p class="text-xs text-[#ff8000] mt-1">{{ number_format($album->reviews_avg_rating, 1) }} / 5</p>
                    @endif
                </a>
            @empty
                <p class="col-span-full text-sm text-slate-500">No albums yet.</p>
            @endforelse
        </div>
    </section>

@endsection
