@extends('admin-layout')

@section('title', 'Manage Songs')

@section('content')

    <!-- Page Header -->
    <header class="bg-panel border-b border-white/5 px-4 sm:px-8 py-6 sm:py-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="uppercase tracking-widest text-xs text-gold font-semibold mb-2">
                    Admin
                </p>
                <h1 class="text-2xl md:text-3xl font-bold text-white">Manage Songs</h1>
            </div>
            <div class="flex flex-wrap justify-end gap-3">
                <a href="/admin/songs/create"
                    class="border border-gold text-gold font-semibold px-5 py-2.5 rounded-md hover:bg-gold hover:text-night transition text-sm">
                    Add New Song
                </a>
                <a href="/admin/music"
                    class="bg-gold text-night font-semibold px-5 py-2.5 rounded-md hover:bg-gold-dark transition text-sm">
                    Find Music
                </a>
            </div>
        </div>
    </header>

    <!-- Songs Table -->
    <section class="px-4 sm:px-8 py-6 sm:py-8 flex-grow">
        <div class="bg-panel border border-white/5 rounded-lg overflow-hidden">

            <!-- Table Header -->
            <div class="hidden md:grid grid-cols-12 gap-4 px-6 py-3 text-xs uppercase tracking-wider text-slate-500 border-b border-white/5">
                <div class="col-span-5">Title</div>
                <div class="col-span-3">Artist</div>
                <div class="col-span-2">Duration</div>
                <div class="col-span-2 text-right">Actions</div>
            </div>

            @forelse ($songs as $song)
                <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center border-b border-white/5 last:border-b-0 hover:bg-raised transition">

                    <div class="col-span-8 md:col-span-5">
                        <p class="text-slate-100 font-medium text-sm">{{ $song->title }}</p>
                        <p class="text-xs text-slate-500 md:hidden">{{ $song->artist->name }} - {{ $song->duration }}</p>
                    </div>

                    <div class="hidden md:block col-span-3 text-sm text-slate-400">{{ $song->artist->name }}</div>
                    <div class="hidden md:block col-span-2 text-sm text-slate-500">{{ $song->duration }}</div>

                    <div class="col-span-4 md:col-span-2 flex items-center justify-end gap-4">
                        <a href="/admin/songs/{{ $song->id }}/edit"
                            class="text-xs max-lg:text-sm max-lg:py-2 text-slate-400 hover:text-gold transition">
                            Edit
                        </a>
                        <form class="flex" action="/admin/songs/{{ $song->id }}" method="POST"
                            onsubmit="return confirm('Delete this song?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs max-lg:text-sm max-lg:py-2 text-slate-400 hover:text-red-500 transition">
                                Delete
                            </button>
                        </form>
                    </div>

                </div>
            @empty
                <div class="px-6 py-10 text-center text-sm text-slate-500">
                    No songs yet. Add your first one to get started.
                </div>
            @endforelse

        </div>
        <x-pages :items="$songs"/>
    </section>

@endsection
