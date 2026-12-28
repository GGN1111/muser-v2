@extends('layout')

@section('title', "{$user->name} (@{$user->username})")

@section('content')

    <header class="page-head py-10">
        <div class="max-w-6xl mx-auto px-4 flex flex-wrap items-center gap-x-8 gap-y-6">
            <x-avatar :user="$user" class="w-28 h-28 text-5xl ring-4 ring-gold"/>
            <div class="flex-1 min-w-[15rem]">
                <h1 class="text-3xl md:text-4xl font-extrabold text-white break-words">{{ $user->name }}</h1>
                <p class="text-gold break-words">{{ '@'.$user->username }}</p>
                {{-- A disabled account keeps its reviews and lists, but not its picture or bio. --}}
                @if ($user->bio && ! $user->disabled_at)
                    <p class="text-slate-200 mt-3 max-w-2xl whitespace-pre-line break-words">{{ $user->bio }}</p>
                @endif
                @if ($user->is(auth()->user()))
                    <a href="/profile" class="inline-block text-sm text-gold hover:underline mt-3">Edit profile</a>
                @endif
            </div>
            <dl class="flex gap-6">
                @foreach ($totals as $label => $total)
                    <div class="flex flex-col-reverse">
                        <dt class="text-xs text-slate-300">{{ $label }}</dt>
                        <dd class="text-2xl font-extrabold text-white">{{ $total }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </header>

    <div class="max-w-6xl mx-auto px-4 py-10 w-full flex-grow space-y-10">
        @if ($favorites->isNotEmpty() || $user->is(auth()->user()))
            <section>
                <h2 class="text-xl font-extrabold text-white mb-4">Favorite songs</h2>
                @if ($favorites->isEmpty())
                    <p class="text-sm text-slate-400"><a href="/profile#favorites" class="text-gold hover:underline">Pick up to four songs</a> to show here.</p>
                @else
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-x-5 gap-y-6" data-rise>
                        @foreach ($favorites as $song)
                            <x-cover-card :item="$song" :href="'/songs/'.$song->id"/>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            <section class="min-w-0">
                <h2 class="text-xl font-extrabold text-white mb-4">Latest song ratings</h2>
                <div class="space-y-3" data-rise>
                    @forelse ($songRatings as $rating)
                        <x-review-item :score="$rating->rating" :href="'/songs/'.$rating->song_id.'#reviews'" :title="$rating->song->title"
                            :by="$rating->song->artist->name" :content="$rating->content"/>
                    @empty
                        <p class="text-sm text-slate-400">No song ratings yet.</p>
                    @endforelse
                </div>
            </section>

            <section class="min-w-0">
                <h2 class="text-xl font-extrabold text-white mb-4">Latest album reviews</h2>
                <div class="space-y-3" data-rise>
                    @forelse ($reviews as $review)
                        <x-review-item :score="$review->rating" :href="'/albums/'.$review->album_id.'#reviews'" :title="$review->album->title"
                            :by="$review->album->artist->name" :content="$review->content"/>
                    @empty
                        <p class="text-sm text-slate-400">No album reviews yet.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <section>
            <h2 class="text-xl font-extrabold text-white mb-4">Lists</h2>
            @include('list-links', ['empty' => 'No lists yet.'])
        </section>
    </div>

@endsection
