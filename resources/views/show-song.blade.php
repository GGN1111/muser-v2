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
    </x-music-hero>

    @include('reviews', [
        'reviews' => $song->ratings,
        'noun' => 'song',
        'action' => "/songs/{$song->id}/ratings",
        'deletePath' => '/song-ratings',
        'cover' => $song->coverUrl(),
    ])

@endsection
