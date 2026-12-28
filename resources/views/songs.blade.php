@extends('layout')

@section('title', 'Songs')

@section('content')

    <!-- Page Header -->
    <header class="page-head py-10">
        <div class="max-w-5xl mx-auto px-4">
            <h1 class="text-3xl md:text-4xl font-extrabold text-white">Songs</h1>
            <p class="text-slate-400 mt-2">Tracks the community is logging, rating, and reviewing this week.</p>
        </div>
    </header>

    <!-- Songs -->
    <section class="max-w-5xl mx-auto px-4 py-10 w-full flex-grow">

        <nav class="flex gap-2 mb-5 text-sm font-bold" aria-label="Sort songs">
            @foreach (['Newest' => false, 'Top rated' => true] as $label => $isTop)
                <a href="/songs{{ $isTop ? '?sort=top' : '' }}" @if ($top === $isTop) aria-current="page" @endif
                    class="rounded-full px-4 py-2 {{ $top === $isTop ? 'bg-gold text-night' : 'bg-panel text-slate-300 hover:text-gold' }}">{{ $label }}</a>
            @endforeach
        </nav>

        @if ($songs->isEmpty())
            <p class="text-sm text-slate-400">{{ $top ? 'No songs have been rated yet.' : 'No songs have been logged yet.' }}</p>
        @else
            <ol data-rise>
                @foreach ($songs as $song)
                    <x-song-row :song="$song" :rank="$top ? $loop->iteration : null"/>
                @endforeach
            </ol>
        @endif

    </section>

@endsection
