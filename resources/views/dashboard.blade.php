@extends('layout')

@section('title', 'Dashboard')

@section('content')

    <header class="bg-[#171b1f] border-b border-white/5 py-14">
        <div class="max-w-4xl mx-auto px-4">
            <p class="uppercase tracking-widest text-xs text-[#e8b647] font-semibold mb-3">Your account</p>
            <h1 class="text-3xl md:text-4xl font-bold text-white">Hi, {{ auth()->user()->name }}</h1>
            <div class="flex flex-wrap gap-x-6 gap-y-2 mt-4 text-sm">
                <a href="/users/{{ auth()->user()->username }}" class="text-[#e8b647] hover:underline">Public profile</a>
                <a href="/stats" class="text-[#e8b647] hover:underline">Your stats</a>
                <a href="/albums" class="text-[#e8b647] hover:underline">Browse albums</a>
                <a href="/profile" class="text-[#e8b647] hover:underline">Edit profile</a>
            </div>
        </div>
    </header>

    <section class="max-w-4xl mx-auto px-4 py-16 w-full flex-grow">
        <h2 class="text-xl font-bold text-white mb-6">Your reviews ({{ $reviews->count() }})</h2>

        <div class="space-y-4">
            @forelse ($reviews as $review)
                <a href="/albums/{{ $review->album_id }}#review"
                    class="block bg-[#171b1f] border border-white/5 rounded-lg p-6 hover:border-[#e8b647]/40 transition">
                    <p class="text-sm text-slate-200 font-medium">
                        {{ $review->album->title }}
                        <span class="text-slate-500">{{ $review->album->artist->name }}</span>
                        <span class="text-[#ff8000] ml-2">{{ $review->rating }} / 5</span>
                    </p>
                    @if ($review->content)
                        <p class="text-sm text-slate-400 mt-2 whitespace-pre-line break-words">{{ $review->content }}</p>
                    @endif
                </a>
            @empty
                <p class="text-sm text-slate-500">You have not reviewed anything yet. Pick an album to start.</p>
            @endforelse
        </div>

        <h2 class="text-xl font-bold text-white mt-12 mb-6">Your song ratings ({{ $songRatings->count() }})</h2>

        <div class="space-y-4">
            @forelse ($songRatings as $rating)
                <a href="/songs/{{ $rating->song_id }}#review"
                    class="block bg-[#171b1f] border border-white/5 rounded-lg p-6 text-sm hover:border-[#e8b647]/40 transition">
                    <span class="text-slate-200 font-medium">{{ $rating->song->title }}</span>
                    <span class="text-slate-500">{{ $rating->song->artist->name }}</span>
                    <span class="text-[#ff8000] ml-2">{{ $rating->rating }} / 5</span>
                    @if ($rating->content)
                        <p class="text-slate-400 mt-2 whitespace-pre-line break-words">{{ $rating->content }}</p>
                    @endif
                </a>
            @empty
                <p class="text-sm text-slate-500">You have not rated any songs yet.</p>
            @endforelse
        </div>

        <div class="flex items-center justify-between mt-12 mb-6">
            <h2 class="text-xl font-bold text-white">Your lists ({{ $lists->count() }})</h2>
            <a href="/lists/create" class="text-sm text-[#e8b647] hover:underline">New list</a>
        </div>

        <div class="space-y-4">
            @forelse ($lists as $list)
                <a href="/lists/{{ $list->id }}"
                    class="flex justify-between gap-4 bg-[#171b1f] border border-white/5 rounded-lg p-6 text-sm hover:border-[#e8b647]/40 transition">
                    <span class="text-slate-200 font-medium break-words min-w-0">{{ $list->title }}</span>
                    <span class="text-slate-500 shrink-0">{{ $list->albums_count }} {{ Str::plural('album', $list->albums_count) }}</span>
                </a>
            @empty
                <p class="text-sm text-slate-500">You have not made any lists yet.</p>
            @endforelse
        </div>
    </section>

@endsection
