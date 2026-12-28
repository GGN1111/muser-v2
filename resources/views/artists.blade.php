@extends('layout')

@section('title', 'Artists')

@section('content')

    <header class="bg-[#171b1f] border-b border-white/5 py-14">
        <div class="max-w-6xl mx-auto px-4">
            <h1 class="text-3xl md:text-4xl font-bold text-white">Artists</h1>
            <p class="text-slate-400 mt-2">Everyone in the Muser catalogue.</p>
        </div>
    </header>

    <section class="max-w-6xl mx-auto px-4 py-16 w-full flex-grow">
        @if ($trending->isNotEmpty())
            <h2 class="text-xl font-bold text-white">Trending</h2>
            <p class="text-sm text-slate-400 mt-1 mb-6">Rated by the most people in the last 30 days.</p>
            <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-14">
                @foreach ($trending as $artist)
                    <li>
                        <a href="/artists/{{ $artist->id }}" class="h-full flex items-center gap-4 min-w-0 bg-[#171b1f] border border-white/5 rounded-lg p-6 hover:border-[#e8b647]/40 transition">
                            <span class="text-2xl font-bold text-[#e8b647]">{{ $loop->iteration }}</span>
                            @if ($artist->imageUrl())
                                <img src="{{ $artist->imageUrl() }}" alt="" class="w-14 h-14 object-cover rounded-md border border-white/10 shrink-0">
                            @endif
                            <div class="min-w-0">
                                <h3 class="font-semibold text-white break-words">{{ $artist->name }}</h3>
                                <p class="text-xs text-slate-400 mt-1">{{ $artist->recent_ratings_count }} {{ Str::plural('rating', $artist->recent_ratings_count) }} from {{ $artist->people_count }} {{ Str::plural('person', $artist->people_count) }}</p>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ol>
            <h2 class="text-xl font-bold text-white mb-6">All artists</h2>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($artists as $artist)
                <a href="/artists/{{ $artist->id }}" class="flex items-center gap-4 min-w-0 bg-[#171b1f] border border-white/5 rounded-lg p-6 hover:border-[#e8b647]/40 transition">
                    @if ($artist->imageUrl())
                        <img src="{{ $artist->imageUrl() }}" alt="" class="w-14 h-14 object-cover rounded-md border border-white/10 shrink-0">
                    @endif
                    <div class="min-w-0">
                        <h2 class="font-semibold text-white break-words">{{ $artist->name }}</h2>
                        <p class="text-xs text-slate-500 mt-1">{{ $artist->albums_count }} {{ Str::plural('album', $artist->albums_count) }}, {{ $artist->songs_count }} {{ Str::plural('song', $artist->songs_count) }}</p>
                    </div>
                </a>
            @empty
                <p class="col-span-full text-sm text-slate-500">No artists yet.</p>
            @endforelse
        </div>
    </section>

@endsection
