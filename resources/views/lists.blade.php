@extends('layout')

@section('title', 'Lists')

@section('content')

    <!-- Page Header -->
    <header class="page-head py-10">
        <div class="max-w-6xl mx-auto px-4 flex flex-wrap items-end justify-between gap-6">
            <div>
                <h1 class="text-3xl md:text-4xl font-extrabold text-white">Lists</h1>
                <p class="text-slate-400 mt-2">Album rankings and rotations made by the community.</p>
            </div>
            <a href="/lists/create"
                class="bg-gold text-night font-bold px-5 py-2.5 rounded-md hover:bg-gold-dark transition text-sm">
                New list
            </a>
        </div>
    </header>

    <!-- Lists Grid -->
    <section class="max-w-6xl mx-auto px-4 py-10 w-full flex-grow">

        @if (session('status'))
            <p role="status" class="text-sm text-gold mb-6">{{ session('status') }}</p>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5" data-rise>
            @forelse ($lists as $list)
                <a href="/lists/{{ $list->id }}" class="bg-panel border border-white/5 rounded-lg p-5 hover:border-gold/40 transition flex flex-col min-w-0">
                    <div class="grid grid-cols-4 gap-1 mb-4">
                        @foreach ($list->albums->take(4) as $album)
                            <img src="{{ $album->coverUrl() }}" alt="" class="w-full aspect-square object-cover rounded">
                        @endforeach
                        @for ($i = $list->albums->count(); $i < 4; $i++)
                            <span class="aspect-square rounded bg-raised"></span>
                        @endfor
                    </div>
                    <div class="flex items-center justify-between gap-4 mb-2">
                        <span class="text-xs font-bold text-gold shrink-0">
                            {{ $list->albums->count() }} {{ Str::plural('album', $list->albums->count()) }}
                        </span>
                        <span class="text-xs text-slate-500 truncate">by {{ $list->user->name }}</span>
                    </div>
                    <h2 class="text-lg font-extrabold text-white mb-2 break-words">{{ $list->title }}</h2>
                    <p class="text-sm text-slate-400 flex-grow break-words">{{ Str::limit($list->description, 140) }}</p>
                </a>
            @empty
                <p class="col-span-full text-sm text-slate-500">No lists yet. Make the first one.</p>
            @endforelse
        </div>

        @if ($lists->hasPages())
            <nav class="flex justify-between mt-10 text-sm text-gold" aria-label="Pages">
                <span>@if ($lists->previousPageUrl())<a href="{{ $lists->previousPageUrl() }}" class="hover:underline">Newer lists</a>@endif</span>
                <span>@if ($lists->nextPageUrl())<a href="{{ $lists->nextPageUrl() }}" class="hover:underline">Older lists</a>@endif</span>
            </nav>
        @endif

    </section>

@endsection
