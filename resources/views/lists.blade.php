@extends('layout')

@section('title', 'Lists')

@section('content')

    <!-- Page Header -->
    <header class="bg-[#171b1f] border-b border-white/5 py-14">
        <div class="max-w-6xl mx-auto px-4 flex flex-wrap items-end justify-between gap-6">
            <div>
                <p class="uppercase tracking-widest text-xs text-[#ff8000] font-semibold mb-3">
                    Browse
                </p>
                <h1 class="text-3xl md:text-4xl font-bold text-white">Lists</h1>
                <p class="text-slate-400 mt-2">Album rankings and rotations made by the community.</p>
            </div>
            <a href="/lists/create"
                class="bg-[#00e054] text-[#14181c] font-semibold px-5 py-2.5 rounded-md hover:bg-[#00c94a] transition text-sm">
                New list
            </a>
        </div>
    </header>

    <!-- Lists Grid -->
    <section class="max-w-6xl mx-auto px-4 py-16 w-full flex-grow">

        @if (session('status'))
            <p role="status" class="text-sm text-[#00e054] mb-6">{{ session('status') }}</p>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($lists as $list)
                <a href="/lists/{{ $list->id }}" class="bg-[#171b1f] border border-white/5 rounded-lg p-6 hover:border-[#00e054]/40 transition flex flex-col min-w-0">
                    <div class="flex items-center justify-between gap-4 mb-4">
                        <span class="text-xs font-semibold text-[#ff8000] shrink-0">
                            {{ $list->albums->count() }} {{ Str::plural('album', $list->albums->count()) }}
                        </span>
                        <span class="text-xs text-slate-500 truncate">by {{ $list->user->name }}</span>
                    </div>
                    <h2 class="text-lg font-semibold text-white mb-2 break-words">{{ $list->title }}</h2>
                    <p class="text-sm text-slate-400 flex-grow break-words">{{ Str::limit($list->description, 140) }}</p>
                    <div class="flex gap-1 mt-5 h-12">
                        @foreach ($list->albums->take(4) as $album)
                            <img
                                src="{{ $album->cover_image_url ?? 'https://placehold.co/100x100/1e293b/a9a9a9?text=No+Cover' }}"
                                alt="{{ $album->title }}"
                                class="w-12 h-12 object-cover border border-white/10 rounded-sm"
                            >
                        @endforeach
                        @if ($list->albums->count() > 4)
                            <span class="w-12 h-12 bg-[#1c2228] border border-white/10 rounded-sm flex items-center justify-center text-xs text-slate-400">+{{ $list->albums->count() - 4 }}</span>
                        @endif
                    </div>
                </a>
            @empty
                <p class="col-span-full text-sm text-slate-500">No lists yet. Make the first one.</p>
            @endforelse
        </div>

        @if ($lists->hasPages())
            <nav class="flex justify-between mt-10 text-sm text-[#00e054]" aria-label="Pages">
                <span>@if ($lists->previousPageUrl())<a href="{{ $lists->previousPageUrl() }}" class="hover:underline">Newer lists</a>@endif</span>
                <span>@if ($lists->nextPageUrl())<a href="{{ $lists->nextPageUrl() }}" class="hover:underline">Older lists</a>@endif</span>
            </nav>
        @endif

    </section>

@endsection
