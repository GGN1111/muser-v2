@extends('layout')

@section('title', 'Home')

@section('content')

    @if ($featured)
        <!-- Featured song -->
        <section class="tinted">
            <img src="{{ $featured->coverUrl() }}" alt="" class="tint">
            <div class="max-w-6xl mx-auto px-4 py-10 md:py-12 flex flex-wrap items-center justify-between gap-x-10 gap-y-8">
                <div class="flex-1 min-w-[16rem]">
                    <p class="text-sm font-bold text-gold">{{ $featured->label }}</p>
                    <h1 class="text-4xl md:text-6xl font-extrabold text-white leading-tight mt-1 break-words">{{ $featured->title }}</h1>
                    <p class="text-lg text-slate-200 mt-1"><a href="/artists/{{ $featured->artist_id }}" class="hover:text-gold">{{ $featured->artist->name }}</a></p>
                    <div class="flex items-center gap-4 mt-6">
                        <a href="/songs/{{ $featured->id }}#review" class="bg-gold text-night font-bold px-6 py-3 rounded-md hover:bg-gold-dark">Rate this song</a>
                        @if ($featured->ratings_count)
                            <x-score :value="number_format($featured->ratings_avg_rating, 1)" class="!w-12 !h-12"/>
                            <span class="text-sm text-slate-200">{{ $featured->ratings_count }} {{ Str::plural('rating', $featured->ratings_count) }}</span>
                        @endif
                    </div>
                </div>
                {{-- The record sticks out halfway, so leave room for it. --}}
                <a href="/songs/{{ $featured->id }}" tabindex="-1" aria-hidden="true" class="block relative w-52 md:w-64 mr-[6.5rem] md:mr-32">
                    <span class="cover absolute inset-0 translate-x-1/2"><span class="disc spin"></span></span>
                    <x-cover :src="$featured->coverUrl()" :disc="false"/>
                </a>
            </div>
        </section>
    @endif

    @if (! $featured || ! auth()->check())
        <!-- What Muser is, for people who are new -->
        <section class="border-b border-white/5 {{ $featured ? 'bg-panel' : 'page-head' }}">
            <div class="max-w-6xl mx-auto px-4 py-8 flex flex-wrap items-center justify-between gap-x-10 gap-y-6">
                <div class="max-w-2xl">
                    <h2 class="text-2xl font-extrabold text-white">Log. Rate. Review.</h2>
                    <p class="text-slate-300 mt-2">
                        Log, rate, and review the songs you listen to. Muser is the social platform
                        for music lovers to track their listening, discover new artists, and see what
                        the community is spinning right now.
                    </p>
                    <div class="flex flex-wrap gap-3 mt-5 text-sm">
                        <a href="/songs" class="bg-gold text-night font-bold px-5 py-2.5 rounded-md hover:bg-gold-dark">Browse Songs</a>
                        <a href="/lists" class="border border-slate-600 text-slate-200 font-bold px-5 py-2.5 rounded-md hover:border-gold hover:text-gold">Explore Lists</a>
                    </div>
                </div>
                @unless ($featured)
                    <img src="/images/muser-logo.png?v=3" alt="Muser" width="2000" height="2000" class="w-56 h-auto rounded-2xl border border-white/10">
                @endunless
            </div>
        </section>
    @endif

    {{-- New people read this first. Members see it below their own music. --}}
    @guest
        @include('services')
    @endguest

    <div class="max-w-6xl mx-auto px-4 {{ auth()->check() ? 'py-10' : 'pt-2 pb-10' }} w-full flex-grow space-y-12">

        @if ($recommended)
            <section>
                <h2 class="text-2xl font-extrabold text-white mb-5">Recommended for you</h2>
                @if ($recommended->isEmpty())
                    <p class="text-sm text-slate-400">
                        Nothing to suggest yet. Rate more <a href="/songs" class="text-gold hover:underline">songs</a>
                        and <a href="/albums" class="text-gold hover:underline">albums</a> you like, and matches will show up here.
                    </p>
                @else
                    <div class="card-grid" data-rise>
                        @foreach ($recommended as $song)
                            <x-cover-card :item="$song" :href="'/songs/'.$song->id" :note="$song->reason"/>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-10 gap-y-12">
            <section class="min-w-0">
                <div class="flex items-baseline justify-between mb-4">
                    <h2 class="text-2xl font-extrabold text-white">Popular Songs</h2>
                    <a href="/songs" class="text-sm text-gold hover:underline">View all</a>
                </div>
                @if ($songs->isEmpty())
                    <p class="text-sm text-slate-400">No songs yet.</p>
                @else
                    <ol data-rise>
                        @foreach ($songs as $song)
                            <x-song-row :song="$song" :rank="$loop->iteration"/>
                        @endforeach
                    </ol>
                @endif
            </section>

            <section class="min-w-0">
                <h2 class="text-2xl font-extrabold text-white mb-4">Fresh reviews</h2>
                <div class="space-y-3" data-rise>
                    @forelse ($fresh as $item)
                        <x-review-item :score="$item->review->rating" :href="$item->url" :title="$item->about->title"
                            :by="'by @'.$item->review->user->username" :content="Str::limit($item->review->content, 140)"/>
                    @empty
                        <p class="text-sm text-slate-400">No written reviews yet. Rate a song and write the first one.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <section>
            <div class="flex items-baseline justify-between mb-5">
                <h2 class="text-2xl font-extrabold text-white">Popular Albums</h2>
                <a href="/albums" class="text-sm text-gold hover:underline">View all</a>
            </div>
            @if ($albums->isEmpty())
                <p class="text-sm text-slate-400">No albums yet.</p>
            @else
                @include('album-grid')
            @endif
        </section>
    </div>

    @auth
        @include('services')
    @endauth

@endsection
