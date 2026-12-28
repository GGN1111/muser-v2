@extends('layout')

@section('title', $genre->name)

@section('content')

    <header class="bg-[#171b1f] border-b border-white/5 py-14">
        <div class="max-w-6xl mx-auto px-4">
            <a href="/genres" class="text-sm text-slate-500 hover:text-[#00e054]">Genres</a>
            <h1 class="text-3xl md:text-4xl font-bold text-white mt-3 break-words">{{ $genre->name }}</h1>
            @if ($genre->description)
                <p class="text-slate-400 mt-3 max-w-2xl whitespace-pre-line break-words">{{ $genre->description }}</p>
            @endif
        </div>
    </header>

    <section class="max-w-6xl mx-auto px-4 py-16 w-full flex-grow">
        @if ($albums->isEmpty())
            <p class="text-sm text-slate-500">No albums in this genre yet.</p>
        @else
            @include('album-grid')
        @endif
    </section>

@endsection
