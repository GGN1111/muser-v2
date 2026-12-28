@extends('admin-layout')

@section('title', 'Find Music')

@section('content')

    <header class="bg-panel border-b border-white/5 px-4 sm:px-8 py-6 sm:py-8">
        <h1 class="text-2xl md:text-3xl font-bold text-white">Find Music</h1>
        <p class="text-sm text-slate-400 mt-1">Search for a real song, then add it with its cover or add its whole album.</p>
        <form action="/admin/music" role="search" class="flex gap-3 mt-5 max-w-2xl">
            <input type="search" name="q" value="{{ $text }}" required maxlength="100" aria-label="Song and artist" placeholder="Song and artist, like: Joji Run" @if ($text === '') autofocus @endif
                class="flex-grow min-w-0 bg-night border border-white/10 text-slate-200 rounded-md px-3 py-2 [color-scheme:dark] placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-gold">
            <button type="submit" class="bg-gold text-night font-bold px-5 py-2 rounded-md hover:bg-gold-dark">Search</button>
        </form>
    </header>

    <section class="px-4 sm:px-8 py-6 sm:py-8 flex-grow max-w-5xl w-full space-y-5">
        @if (session('status'))
            <p role="status" class="text-sm text-gold">
                {{ session('status') }}
                @if (session('added'))
                    <a href="{{ session('added') }}" class="underline">See it</a>
                @endif
            </p>
        @endif
        @include('form-errors')

        @if ($offline)
            <p class="text-sm text-slate-300">The music database did not answer. Try again in a moment.</p>
        @elseif ($text !== '' && ! $results)
            <p class="text-sm text-slate-300">No songs found. Check the spelling, or search for the title and the artist together.</p>
        @elseif ($results)
            <ul class="bg-panel border border-white/5 rounded-lg divide-y divide-white/5">
                @foreach ($results as [$found, $song, $canImprove, $album])
                    <li class="flex flex-wrap items-center gap-x-5 gap-y-3 px-5 py-4">
                        @if ($found['thumbnail'])
                            <img src="{{ $found['thumbnail'] }}" alt="" width="64" height="64" loading="lazy" class="w-16 h-16 rounded-md object-cover bg-night shrink-0">
                        @else
                            <span class="w-16 h-16 rounded-md border border-dashed border-slate-600 flex items-center justify-center text-center text-xs text-slate-400 shrink-0">No cover</span>
                        @endif
                        <div class="flex-1 min-w-[12rem]">
                            <p class="font-bold text-white break-words">{{ $found['title'] }}</p>
                            <p class="text-sm text-slate-300 break-words">{{ $found['artist'] }}</p>
                            <p class="text-xs text-slate-400 mt-0.5 break-words">{{ implode(', ', array_filter([$found['album'] ?? 'No album', $found['year'], $found['duration'], ...$found['genres']])) }}</p>
                        </div>
                        @if ($song)
                            <a href="/songs/{{ $song->id }}" class="text-sm text-gold hover:underline">On Muser</a>
                        @endif
                        @if (! $song || $canImprove)
                            <form method="POST" action="/admin/music" onsubmit="const b = this.querySelector('button'); b.disabled = true; b.textContent = 'Adding…';">
                                @csrf
                                <input type="hidden" name="id" value="{{ $found['id'] }}">
                                <input type="hidden" name="q" value="{{ $text }}">
                                <button type="submit" aria-label="{{ $song ? ($song->album_id ? 'Add cover to' : 'Add album to') : 'Add' }} {{ $found['title'] }} by {{ $found['artist'] }}"
                                    class="border border-gold text-gold text-sm font-bold px-4 py-2 rounded-md hover:bg-gold hover:text-night disabled:opacity-60">
                                    {{ $song ? ($song->album_id ? 'Add cover' : 'Add album and cover') : 'Add song' }}
                                </button>
                            </form>
                        @endif
                        {{-- A single has nothing more to add. --}}
                        @if ($album && count($album['songs']) > 1 && $missing[$album['id']])
                            <form method="POST" action="/admin/music/albums" onsubmit="const b = this.querySelector('button'); b.disabled = true; b.textContent = 'Adding…';">
                                @csrf
                                <input type="hidden" name="id" value="{{ $album['id'] }}">
                                <input type="hidden" name="q" value="{{ $text }}">
                                <button type="submit" aria-label="Add {{ $missing[$album['id']] }} songs from the album {{ $album['album'] }}"
                                    class="bg-gold border border-gold text-night text-sm font-bold px-4 py-2 rounded-md hover:bg-gold-dark disabled:opacity-60">
                                    {{ $missing[$album['id']] < count($album['songs']) ? "Add {$missing[$album['id']]} more from album" : "Add whole album ({$missing[$album['id']]} songs)" }}
                                </button>
                            </form>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif

        <p class="text-xs text-slate-400">
            Song details come from <a href="https://musicbrainz.org" class="text-gold hover:underline">MusicBrainz</a>
            and covers from the <a href="https://coverartarchive.org" class="text-gold hover:underline">Cover Art Archive</a>.
            Covers still belong to their artists and labels.
        </p>
    </section>

@endsection
