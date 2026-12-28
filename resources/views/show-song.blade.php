@extends('layout')

@section('title', $song->title)

@section('content')

    <header class="bg-[#171b1f] border-b border-white/5 py-14">
        <div class="max-w-4xl mx-auto px-4">
            <a href="/songs" class="text-sm text-slate-500 hover:text-[#e8b647]">Songs</a>
            <h1 class="text-3xl md:text-4xl font-bold text-white mt-3 break-words">{{ $song->title }}</h1>
            <p class="text-slate-400 mt-2">
                <a href="/artists/{{ $song->artist_id }}" class="hover:text-[#e8b647]">{{ $song->artist->name }}</a>
                <span class="text-slate-500 ml-2">{{ $song->duration }}</span>
            </p>
            @if ($song->album)
                <p class="text-sm text-slate-500 mt-1">From <a href="/albums/{{ $song->album_id }}" class="text-slate-300 hover:text-[#e8b647]">{{ $song->album->title }}</a></p>
            @endif
            @if ($song->ratings->isNotEmpty())
                <p class="text-[#ff8000] font-semibold mt-4">
                    {{ number_format($song->ratings->avg('rating'), 1) }} / 5
                    <span class="text-slate-500 text-sm font-normal">from {{ $song->ratings->count() }} {{ Str::plural('rating', $song->ratings->count()) }}</span>
                </p>
            @endif
        </div>
    </header>

    <div class="pt-16 flex-grow">
        @include('reviews', [
            'reviews' => $song->ratings,
            'noun' => 'song',
            'action' => "/songs/{$song->id}/ratings",
            'deletePath' => '/song-ratings',
            'textRequired' => false,
            'cover' => $song->album?->imageUrl() ?? $song->album?->cover_image_url,
        ])
    </div>

@endsection
