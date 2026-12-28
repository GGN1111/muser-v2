@extends('layout')

@section('title', 'Artists')

@section('content')

    <header class="page-head py-10">
        <div class="max-w-6xl mx-auto px-4">
            <h1 class="text-3xl md:text-4xl font-extrabold text-white">Artists</h1>
            <p class="text-slate-400 mt-2">Everyone in the Muser catalogue.</p>
        </div>
    </header>

    <section class="max-w-6xl mx-auto px-4 py-10 w-full flex-grow">
        @if ($trending->isNotEmpty())
            <h2 class="text-xl font-extrabold text-white">Trending</h2>
            <p class="text-sm text-slate-400 mt-1 mb-6">Rated by the most people in the last 30 days.</p>
            <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-10" data-rise>
                @foreach ($trending as $artist)
                    <li>
                        <x-artist-card :artist="$artist" :rank="$loop->iteration">{{ $artist->recent_ratings_count }} {{ Str::plural('rating', $artist->recent_ratings_count) }} from {{ $artist->people_count }} {{ Str::plural('person', $artist->people_count) }}</x-artist-card>
                    </li>
                @endforeach
            </ol>
            <h2 class="text-xl font-extrabold text-white mb-4">All artists</h2>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4" data-rise>
            @forelse ($artists as $artist)
                <x-artist-card :artist="$artist">{{ $artist->albums_count }} {{ Str::plural('album', $artist->albums_count) }}, {{ $artist->songs_count }} {{ Str::plural('song', $artist->songs_count) }}</x-artist-card>
            @empty
                <p class="col-span-full text-sm text-slate-500">No artists yet.</p>
            @endforelse
        </div>
        <x-pages :items="$artists"/>
    </section>

@endsection
