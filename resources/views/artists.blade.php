@extends('layout')

@section('title', 'Artists')

@section('content')

    <header class="bg-[#171b1f] border-b border-white/5 py-14">
        <div class="max-w-6xl mx-auto px-4">
            <h1 class="text-3xl md:text-4xl font-bold text-white">Artists</h1>
            <p class="text-slate-400 mt-2">Everyone in the Muser catalogue.</p>
        </div>
    </header>

    <section class="max-w-6xl mx-auto px-4 py-16 w-full flex-grow">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($artists as $artist)
                <a href="/artists/{{ $artist->id }}" class="flex items-center gap-4 min-w-0 bg-[#171b1f] border border-white/5 rounded-lg p-6 hover:border-[#00e054]/40 transition">
                    @if ($artist->imageUrl())
                        <img src="{{ $artist->imageUrl() }}" alt="" class="w-14 h-14 object-cover rounded-md border border-white/10 shrink-0">
                    @endif
                    <div class="min-w-0">
                        <h2 class="font-semibold text-white break-words">{{ $artist->name }}</h2>
                        <p class="text-xs text-slate-500 mt-1">{{ $artist->albums_count }} {{ Str::plural('album', $artist->albums_count) }}, {{ $artist->songs_count }} {{ Str::plural('song', $artist->songs_count) }}</p>
                    </div>
                </a>
            @empty
                <p class="col-span-full text-sm text-slate-500">No artists yet.</p>
            @endforelse
        </div>
    </section>

@endsection
