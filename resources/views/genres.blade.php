@extends('layout')

@section('title', 'Genres')

@section('content')

    <header class="bg-[#171b1f] border-b border-white/5 py-14">
        <div class="max-w-6xl mx-auto px-4">
            <h1 class="text-3xl md:text-4xl font-bold text-white">Genres</h1>
            <p class="text-slate-400 mt-2">Find albums by sound.</p>
        </div>
    </header>

    <section class="max-w-6xl mx-auto px-4 py-16 w-full flex-grow">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($genres as $genre)
                <a href="/genres/{{ $genre->id }}" class="block min-w-0 bg-[#171b1f] border border-white/5 rounded-lg p-6 hover:border-[#e8b647]/40 transition">
                    <h2 class="font-semibold text-white break-words">{{ $genre->name }}</h2>
                    <p class="text-xs text-slate-500 mt-1">{{ $genre->albums_count }} {{ Str::plural('album', $genre->albums_count) }}</p>
                </a>
            @empty
                <p class="col-span-full text-sm text-slate-500">No genres yet.</p>
            @endforelse
        </div>
    </section>

@endsection
