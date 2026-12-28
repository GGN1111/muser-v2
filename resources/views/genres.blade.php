@extends('layout')

@section('title', 'Genres')

@section('content')

    <header class="page-head py-10">
        <div class="max-w-6xl mx-auto px-4">
            <h1 class="text-3xl md:text-4xl font-extrabold text-white">Genres</h1>
            <p class="text-slate-400 mt-2">Find albums by sound.</p>
        </div>
    </header>

    <section class="max-w-6xl mx-auto px-4 py-10 w-full flex-grow">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4" data-rise>
            @forelse ($genres as $genre)
                <a href="/genres/{{ $genre->id }}" class="flex items-center gap-4 min-w-0 bg-panel border border-white/5 rounded-lg p-4 hover:border-gold/40 transition">
                    <img src="{{ App\Support\CoverArt::url($genre->name) }}" alt="" class="w-14 h-14 rounded-md shrink-0">
                    <div class="min-w-0">
                    <h2 class="font-extrabold text-white break-words">{{ $genre->name }}</h2>
                    <p class="text-xs text-slate-500 mt-1">{{ $genre->albums_count }} {{ Str::plural('album', $genre->albums_count) }}</p>
                    </div>
                </a>
            @empty
                <p class="col-span-full text-sm text-slate-500">No genres yet.</p>
            @endforelse
        </div>
    </section>

@endsection
