@extends('layout')

@section('title', 'Songs')

@section('content')

    <!-- Page Header -->
    <header class="bg-[#171b1f] border-b border-white/5 py-14">
        <div class="max-w-5xl mx-auto px-4">
            <p class="uppercase tracking-widest text-xs text-[#40bcf4] font-semibold mb-3">
                Browse
            </p>
            <h1 class="text-3xl md:text-4xl font-bold text-white">Songs</h1>
            <p class="text-slate-400 mt-2">Tracks the community is logging, rating, and reviewing this week.</p>
        </div>
    </header>

    <!-- Songs Table -->
    <section class="max-w-5xl mx-auto px-4 py-16 w-full flex-grow">

        <div class="bg-[#171b1f] border border-white/5 rounded-lg overflow-hidden">

            <!-- Table Header -->
            <div class="hidden md:grid grid-cols-12 gap-4 px-6 py-3 text-xs uppercase tracking-wider text-slate-500 border-b border-white/5">
                <div class="col-span-6">Title</div>
                <div class="col-span-4">Artist</div>
                <div class="col-span-2 text-right">Duration</div>
            </div>

            @forelse ($songs as $song)
                <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center border-b border-white/5 last:border-b-0 hover:bg-[#1c2228] transition">
                    <div class="col-span-8 md:col-span-6">
                        <p class="text-slate-100 font-medium text-sm">{{ $song->title }}</p>
                        <p class="text-xs text-slate-500 md:hidden">{{ $song->artist }}</p>
                    </div>
                    <div class="hidden md:block col-span-4 text-sm text-slate-400">{{ $song->artist }}</div>
                    <div class="col-span-4 md:col-span-2 text-right text-sm text-slate-500">
                        {{ $song->duration }}
                    </div>
                </div>
            @empty
                <div class="px-6 py-10 text-center text-sm text-slate-500">
                    No songs have been logged yet.
                </div>
            @endforelse

        </div>

    </section>

@endsection
