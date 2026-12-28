@extends('layout')

@section('title', 'Dashboard')

@section('content')

    <header class="page-head py-10">
        <div class="max-w-6xl mx-auto px-4">
            <h1 class="text-3xl md:text-4xl font-extrabold text-white break-words">Hi, {{ '@'.auth()->user()->username }}</h1>
            <div class="flex flex-wrap gap-x-6 gap-y-2 mt-4 text-sm">
                <a href="/users/{{ auth()->user()->username }}" class="text-gold hover:underline">Public profile</a>
                <a href="/stats" class="text-gold hover:underline">Your stats</a>
                <a href="/songs" class="text-gold hover:underline">Browse songs</a>
                <a href="/profile" class="text-gold hover:underline">Edit profile</a>
            </div>
        </div>
    </header>

    <div class="max-w-6xl mx-auto px-4 py-10 w-full flex-grow space-y-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            <section class="min-w-0">
                <h2 class="text-xl font-extrabold text-white mb-4">Your song ratings ({{ $songRatings->count() }})</h2>
                <div class="space-y-3" data-rise>
                    @forelse ($songRatings as $rating)
                        <x-review-item :score="$rating->rating" :href="'/songs/'.$rating->song_id.'#review'" :title="$rating->song->title"
                            :by="$rating->song->artist->name" :content="$rating->content"/>
                    @empty
                        <p class="text-sm text-slate-400">You have not rated any songs yet.</p>
                    @endforelse
                </div>
            </section>

            <section class="min-w-0">
                <h2 class="text-xl font-extrabold text-white mb-4">Your album reviews ({{ $reviews->count() }})</h2>
                <div class="space-y-3" data-rise>
                    @forelse ($reviews as $review)
                        <x-review-item :score="$review->rating" :href="'/albums/'.$review->album_id.'#review'" :title="$review->album->title"
                            :by="$review->album->artist->name" :content="$review->content"/>
                    @empty
                        <p class="text-sm text-slate-400">You have not reviewed any albums yet.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <section>
            <div class="flex items-baseline justify-between mb-4">
                <h2 class="text-xl font-extrabold text-white">Your lists ({{ $lists->count() }})</h2>
                <a href="/lists/create" class="text-sm text-gold hover:underline">New list</a>
            </div>
            @include('list-links', ['empty' => 'You have not made any lists yet.'])
        </section>
    </div>

@endsection
