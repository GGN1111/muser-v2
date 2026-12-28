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

        <nav class="flex gap-2 mb-4 text-sm font-bold" aria-label="Sort songs">
            @foreach (['Newest' => false, 'Top rated' => true] as $label => $isTop)
                <a href="/songs{{ ($query = http_build_query(($isTop ? ['sort' => 'top'] : []) + $filters)) ? "?{$query}" : '' }}" @if ($top === $isTop) aria-current="page" @endif
                    class="rounded-full px-4 py-2 {{ $top === $isTop ? 'bg-gold text-night' : 'bg-panel text-slate-300 hover:text-gold' }}">{{ $label }}</a>
            @endforeach
        </nav>

        <form action="/songs" class="flex flex-wrap items-center gap-2 mb-6 text-sm" aria-label="Filter songs">
            @if ($top)
                <input type="hidden" name="sort" value="top">
            @endif
            @foreach ($choices as $name => [$label, $options])
                @continue($options->isEmpty())
                <select name="{{ $name }}" aria-label="{{ $label }}" class="max-w-[12rem] bg-panel border {{ isset($filters[$name]) ? 'border-gold text-white' : 'border-white/10 text-slate-300' }} rounded-md px-3 py-2 [color-scheme:dark] focus:outline-none focus:ring-2 focus:ring-gold">
                    <option value="">{{ $label }}: all</option>
                    @foreach ($options as $value => $option)
                        <option value="{{ $value }}" @selected(($filters[$name] ?? null) === $value)>{{ $option }}</option>
                    @endforeach
                </select>
            @endforeach
            <button type="submit" class="border border-gold text-gold font-bold px-4 py-2 rounded-md hover:bg-gold hover:text-night">Filter</button>
            @if ($filters)
                <a href="/songs{{ $top ? '?sort=top' : '' }}" class="px-2 py-2 text-slate-300 hover:text-gold">Clear</a>
                <span class="text-slate-400" role="status">{{ $songs->total() }} {{ Str::plural('song', $songs->total()) }}</span>
            @endif
        </form>

        @if ($songs->isEmpty())
            <p class="text-sm text-slate-400">{{ $filters ? 'No songs match these filters.' : ($top ? 'No songs have been rated yet.' : 'No songs have been logged yet.') }}</p>
        @else
            <ol data-rise>
                @foreach ($songs as $song)
                    <x-song-row :song="$song" :rank="$top ? $songs->firstItem() + $loop->index : null"/>
                @endforeach
            </ol>
            <x-pages :items="$songs"/>
        @endif

    </section>

@endsection
