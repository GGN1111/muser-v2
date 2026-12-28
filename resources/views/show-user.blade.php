@extends('layout')

@section('title', "{$user->name} (@{$user->username})")

@section('content')

    <header class="bg-[#171b1f] border-b border-white/5 py-14">
        <div class="max-w-4xl mx-auto px-4">
            <h1 class="text-3xl md:text-4xl font-bold text-white break-words">{{ $user->name }}</h1>
            <p class="text-[#e8b647] mt-1 break-words">{{ '@'.$user->username }}</p>
            {{-- A disabled account keeps its reviews and lists, but not its bio. --}}
            @if ($user->bio && ! $user->disabled_at)
                <p class="text-slate-300 mt-4 max-w-2xl whitespace-pre-line break-words">{{ $user->bio }}</p>
            @endif
            <p class="text-sm text-slate-400 mt-4">
                @foreach ($totals as $label => $total)
                    <span class="mr-5">{{ $label }}: <span class="text-white font-semibold">{{ $total }}</span></span>
                @endforeach
            </p>
            @if ($user->is(auth()->user()))
                <a href="/profile" class="inline-block text-sm text-[#e8b647] hover:underline mt-4">Edit profile</a>
            @endif
        </div>
    </header>

    <div class="max-w-4xl mx-auto px-4 py-16 w-full flex-grow space-y-12">
        <section>
            <h2 class="text-xl font-bold text-white mb-6">Latest reviews</h2>
            <div class="space-y-4">
                @forelse ($reviews as $review)
                    <a href="/albums/{{ $review->album_id }}#reviews" class="block bg-[#171b1f] border border-white/5 rounded-lg p-6 hover:border-[#e8b647]/40 transition">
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
                    <p class="text-sm text-slate-400">No album reviews yet.</p>
                @endforelse
            </div>
        </section>

        <section>
            <h2 class="text-xl font-bold text-white mb-6">Latest song ratings</h2>
            <div class="space-y-4">
                @forelse ($songRatings as $rating)
                    <a href="/songs/{{ $rating->song_id }}#reviews" class="block bg-[#171b1f] border border-white/5 rounded-lg p-6 text-sm hover:border-[#e8b647]/40 transition">
                        <span class="text-slate-200 font-medium">{{ $rating->song->title }}</span>
                        <span class="text-slate-500">{{ $rating->song->artist->name }}</span>
                        <span class="text-[#ff8000] ml-2">{{ $rating->rating }} / 5</span>
                        @if ($rating->content)
                            <span class="block text-slate-400 mt-2 whitespace-pre-line break-words">{{ $rating->content }}</span>
                        @endif
                    </a>
                @empty
                    <p class="text-sm text-slate-400">No song ratings yet.</p>
                @endforelse
            </div>
        </section>

        <section>
            <h2 class="text-xl font-bold text-white mb-6">Lists</h2>
            <div class="space-y-4">
                @forelse ($lists as $list)
                    <a href="/lists/{{ $list->id }}" class="block bg-[#171b1f] border border-white/5 rounded-lg p-6 text-sm hover:border-[#e8b647]/40 transition">
                        <span class="text-slate-200 font-medium break-words">{{ $list->title }}</span>
                        <span class="text-slate-500 ml-2">{{ $list->albums_count }} {{ Str::plural('album', $list->albums_count) }}</span>
                    </a>
                @empty
                    <p class="text-sm text-slate-400">No lists yet.</p>
                @endforelse
            </div>
        </section>
    </div>

@endsection
