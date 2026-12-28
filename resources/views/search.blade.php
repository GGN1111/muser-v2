@extends('layout')

@section('title', $search->isEmpty() ? 'Search' : "Search: {$search->text}")

@section('content')

    <header class="bg-[#171b1f] border-b border-white/5 py-14">
        <div class="max-w-6xl mx-auto px-4">
            <h1 class="text-3xl md:text-4xl font-bold text-white mb-6">Search</h1>
            <form action="/search" role="search" class="flex gap-3 max-w-xl">
                <input type="search" name="q" value="{{ $search->text }}" maxlength="100" required @if ($search->isEmpty()) autofocus @endif
                    aria-label="Search albums, songs and artists" placeholder="Albums, songs and artists"
                    class="flex-grow min-w-0 bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 [color-scheme:dark] placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-[#e8b647]">
                <button type="submit" class="bg-[#e8b647] text-[#14181c] font-semibold px-5 py-2 rounded-md hover:bg-[#d4a235] transition">Search</button>
            </form>
        </div>
    </header>

    <section class="max-w-6xl mx-auto px-4 py-16 w-full flex-grow space-y-12">
        @if ($search->isEmpty())
            <p class="text-slate-400">Type the name of an album, a song or an artist.</p>
        @elseif ($artists->isEmpty() && $albums->isEmpty() && $songs->isEmpty())
            <p class="text-slate-400 break-words">Nothing found for "{{ $search->text }}". Check the spelling or try fewer words.</p>
        @endif

        @if ($artists->isNotEmpty())
            <div>
                <h2 class="text-xl font-bold text-white mb-6">Artists ({{ $artists->count() }})</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($artists->take($limit) as $artist)
                        <a href="/artists/{{ $artist->id }}" class="flex items-center gap-4 min-w-0 bg-[#171b1f] border border-white/5 rounded-lg p-6 hover:border-[#e8b647]/40 transition">
                            @if ($artist->imageUrl())
                                <img src="{{ $artist->imageUrl() }}" alt="" class="w-14 h-14 object-cover rounded-md border border-white/10 shrink-0">
                            @endif
                            <span class="min-w-0">
                                <span class="block font-semibold text-white break-words">{{ $artist->name }}</span>
                                <span class="block text-xs text-slate-400 mt-1">{{ $artist->albums_count }} {{ Str::plural('album', $artist->albums_count) }}, {{ $artist->songs_count }} {{ Str::plural('song', $artist->songs_count) }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($albums->isNotEmpty())
            <div>
                <h2 class="text-xl font-bold text-white mb-6">Albums ({{ $albums->count() }})</h2>
                @include('album-grid', ['albums' => $albums->take($limit)])
            </div>
        @endif

        @if ($songs->isNotEmpty())
            <div>
                <h2 class="text-xl font-bold text-white mb-6">Songs ({{ $songs->count() }})</h2>
                @foreach ($songs->take($limit) as $song)
                    <a href="/songs/{{ $song->id }}" class="flex items-center gap-4 px-6 py-4 bg-[#171b1f] border border-white/5 -mt-px text-sm hover:bg-[#1c2228] transition">
                        <span class="flex-grow min-w-0 truncate text-slate-100 font-medium">{{ $song->title }} <span class="text-slate-400 font-normal ml-1">{{ $song->artist->name }}</span></span>
                        @if ($song->ratings_avg_rating)
                            <span class="text-[#ff8000] shrink-0">{{ number_format($song->ratings_avg_rating, 1) }} / 5</span>
                        @endif
                        <span class="text-slate-500 shrink-0">{{ $song->duration }}</span>
                    </a>
                @endforeach
            </div>
        @endif

        @if (max($artists->count(), $albums->count(), $songs->count()) > $limit)
            <p class="text-sm text-slate-400">Only the first {{ $limit }} of each are shown. Add a word to narrow it down.</p>
        @endif
    </section>

@endsection
