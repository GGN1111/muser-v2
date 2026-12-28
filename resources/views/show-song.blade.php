@extends('layout')

@section('title', $song->title)

@section('content')

    <x-music-hero kind="Song" :item="$song" :ratings="$song->ratings">
        <p class="text-sm text-slate-200 mt-3">
            {{ $song->duration }}
            @if ($song->album)
                <span class="ml-3">From <a href="/albums/{{ $song->album_id }}" class="text-white font-bold hover:text-gold">{{ $song->album->title }}</a></span>
            @endif
        </p>

        @if ($myLists->isNotEmpty())
            <form method="POST" action="/songs/{{ $song->id }}/lists" class="flex flex-wrap gap-3 mt-4">
                @csrf
                <select name="list_id" aria-label="List" required
                    class="min-w-0 max-w-full bg-night border border-white/20 text-slate-200 text-sm rounded-md px-3 py-2">
                    @foreach ($myLists as $list)
                        <option value="{{ $list->id }}">{{ $list->title }}</option>
                    @endforeach
                </select>
                <button type="submit" class="text-sm font-bold text-slate-200 border border-white/20 rounded-md px-4 py-2 hover:border-gold hover:text-gold">
                    Add to list
                </button>
            </form>
        @endif
    </x-music-hero>

    @include('reviews', [
        'reviews' => $song->ratings,
        'noun' => 'song',
        'action' => "/songs/{$song->id}/ratings",
        'deletePath' => '/song-ratings',
        'cover' => $song->coverUrl(),
    ])

@endsection
