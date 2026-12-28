@extends('layout')

@section('title', 'Songs')

@section('content')

    <!-- Page Header -->
    <header class="bg-[#171b1f] border-b border-white/5 py-14">
        <div class="max-w-5xl mx-auto px-4">
            <p class="uppercase tracking-widest text-xs text-[#40bcf4] font-semibold mb-3">
                Browse
            </p>
            <h1 class="text-3xl md:text-4xl font-bold text-white">Songs</h1>
            <p class="text-slate-400 mt-2">Tracks the community is logging, rating, and reviewing this week.</p>
        </div>
    </header>

    <!-- Songs Table -->
    <section class="max-w-5xl mx-auto px-4 py-16 w-full flex-grow">

        <nav class="flex gap-6 mb-6 text-sm" aria-label="Sort songs">
            <a href="/songs" class="{{ $top ? 'text-slate-400' : 'text-white font-semibold' }} hover:text-[#e8b647]">Newest</a>
            <a href="/songs?sort=top" class="{{ $top ? 'text-white font-semibold' : 'text-slate-400' }} hover:text-[#e8b647]">Top rated</a>
        </nav>

        <div class="bg-[#171b1f] border border-white/5 rounded-lg overflow-hidden">

            <!-- Table Header -->
            <div class="hidden md:grid grid-cols-12 gap-4 px-6 py-3 text-xs uppercase tracking-wider text-slate-500 border-b border-white/5">
                <div class="col-span-6">Title</div>
                <div class="col-span-4">Artist</div>
                <div class="col-span-2 text-right">Duration</div>
            </div>

            @forelse ($songs as $song)
                <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center border-b border-white/5 last:border-b-0 hover:bg-[#1c2228] transition">
                    <div class="col-span-8 md:col-span-6">
                        <a href="/songs/{{ $song->id }}" class="text-slate-100 font-medium text-sm hover:text-[#e8b647]">{{ $song->title }}</a>
                        @if ($song->ratings_count)
                            <span class="text-xs text-[#ff8000] ml-2">{{ number_format($song->ratings_avg_rating, 1) }} / 5</span>
                        @endif
                        <p class="text-xs text-slate-500 md:hidden">{{ $song->artist->name }}</p>
                    </div>
                    <div class="hidden md:block col-span-4 text-sm text-slate-400"><a href="/artists/{{ $song->artist_id }}" class="hover:text-[#e8b647]">{{ $song->artist->name }}</a></div>
                    <div class="col-span-4 md:col-span-2 text-right text-sm text-slate-500">
                        {{ $song->duration }}
                    </div>
                </div>
            @empty
                <div class="px-6 py-10 text-center text-sm text-slate-500">
                    {{ $top ? 'No songs have been rated yet.' : 'No songs have been logged yet.' }}
                </div>
            @endforelse

        </div>

    </section>

@endsection
