@extends('layout')

@section('title', $artist->name)

@section('content')

    <header class="bg-[#171b1f] border-b border-white/5 py-14">
        <div class="max-w-6xl mx-auto px-4">
            <a href="/artists" class="text-sm text-slate-500 hover:text-[#00e054]">Artists</a>
            @if ($artist->imageUrl())
                <img src="{{ $artist->imageUrl() }}" alt="{{ $artist->name }}" class="w-40 h-40 object-cover rounded-lg border border-white/10 mt-6">
            @endif
            <h1 class="text-3xl md:text-4xl font-bold text-white mt-3 break-words">{{ $artist->name }}</h1>
            @if ($artist->description)
                <p class="text-slate-400 mt-3 max-w-2xl whitespace-pre-line break-words">{{ $artist->description }}</p>
            @endif
        </div>
    </header>

    <section class="max-w-6xl mx-auto px-4 py-16 w-full flex-grow space-y-12">
        <div>
            <h2 class="text-xl font-bold text-white mb-6">Albums</h2>
            @if ($albums->isEmpty())
                <p class="text-sm text-slate-500">No albums yet.</p>
            @else
                @include('album-grid')
            @endif
        </div>

        <div>
            <h2 class="text-xl font-bold text-white mb-6">Songs</h2>
            @forelse ($songs as $song)
                <a href="/songs/{{ $song->id }}" class="flex items-center gap-4 px-6 py-4 bg-[#171b1f] border border-white/5 -mt-px text-sm hover:bg-[#1c2228] transition">
                    <span class="flex-grow min-w-0 truncate text-slate-100 font-medium">{{ $song->title }}</span>
                    @if ($song->ratings_avg_rating)
                        <span class="text-[#ff8000]">{{ number_format($song->ratings_avg_rating, 1) }} / 5</span>
                    @endif
                    <span class="text-slate-500">{{ $song->duration }}</span>
                </a>
            @empty
                <p class="text-sm text-slate-500">No songs yet.</p>
            @endforelse
        </div>
    </section>

@endsection
