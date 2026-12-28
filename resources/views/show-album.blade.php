@extends('layout')

@section('title', $album->title)

@section('content')

    <x-music-hero kind="Album" :item="$album" :ratings="$album->reviews" noun="review">
        <p class="flex flex-wrap items-center gap-2 text-sm text-slate-200 mt-3">
            <span class="mr-1">{{ $album->release_year }}</span>
            @foreach ($album->genres as $genre)
                <a href="/genres/{{ $genre->id }}" class="text-xs border border-white/20 rounded-full px-3 py-1 hover:border-gold hover:text-gold">{{ $genre->name }}</a>
            @endforeach
        </p>

        <a href="#review" class="inline-block bg-gold text-night text-sm font-bold px-5 py-2.5 rounded-md mt-5 hover:bg-gold-dark">Rate & Review</a>

        @if ($myLists->isNotEmpty())
            <form method="POST" action="/albums/{{ $album->id }}/lists" class="flex flex-wrap gap-3 mt-4">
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
        'reviews' => $album->reviews,
        'noun' => 'album',
        'action' => "/albums/{$album->id}/reviews",
        'deletePath' => '/reviews',
        'cover' => $album->coverUrl(),
        'tracks' => $album->songs,
    ])

@endsection
