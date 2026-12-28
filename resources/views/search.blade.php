@extends('layout')

@section('title', $search->isEmpty() ? 'Search' : "Search: {$search->text}")

@section('content')

    <header class="page-head py-10">
        <div class="max-w-6xl mx-auto px-4">
            <h1 class="text-3xl md:text-4xl font-extrabold text-white mb-6">Search</h1>
            <form action="/search" role="search" class="flex gap-3 max-w-xl">
                <input type="search" name="q" value="{{ $search->text }}" maxlength="100" required @if ($search->isEmpty()) autofocus @endif
                    aria-label="Search albums, songs and artists" placeholder="Albums, songs and artists"
                    class="flex-grow min-w-0 bg-night border border-white/10 text-slate-200 rounded-md px-3 py-2 [color-scheme:dark] placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-gold">
                <button type="submit" class="bg-gold text-night font-bold px-5 py-2 rounded-md hover:bg-gold-dark transition">Search</button>
            </form>
        </div>
    </header>

    <section class="max-w-6xl mx-auto px-4 py-10 w-full flex-grow space-y-10">
        @if ($search->isEmpty())
            <p class="text-slate-400">Type the name of an album, a song or an artist.</p>
        @elseif ($artists->isEmpty() && $albums->isEmpty() && $songs->isEmpty())
            <p class="text-slate-400 break-words">Nothing found for "{{ $search->text }}". Check the spelling or try fewer words.</p>
        @endif

        @if ($artists->isNotEmpty())
            <div>
                <h2 class="text-xl font-extrabold text-white mb-4">Artists ({{ $artists->count() }})</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($artists->take($limit) as $artist)
                        <x-artist-card :artist="$artist">{{ $artist->albums_count }} {{ Str::plural('album', $artist->albums_count) }}, {{ $artist->songs_count }} {{ Str::plural('song', $artist->songs_count) }}</x-artist-card>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($albums->isNotEmpty())
            <div>
                <h2 class="text-xl font-extrabold text-white mb-4">Albums ({{ $albums->count() }})</h2>
                @include('album-grid', ['albums' => $albums->take($limit)])
            </div>
        @endif

        @if ($songs->isNotEmpty())
            <div>
                <h2 class="text-xl font-extrabold text-white mb-4">Songs ({{ $songs->count() }})</h2>
                <ol data-rise>
                    @foreach ($songs->take($limit) as $song)
                        <x-song-row :song="$song"/>
                    @endforeach
                </ol>
            </div>
        @endif

        @if (max($artists->count(), $albums->count(), $songs->count()) > $limit)
            <p class="text-sm text-slate-400">Only the first {{ $limit }} of each are shown. Add a word to narrow it down.</p>
        @endif
    </section>

@endsection
