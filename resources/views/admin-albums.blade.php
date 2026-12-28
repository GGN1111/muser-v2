@extends('admin-layout')

@section('title', 'Manage Albums')

@section('content')

    <!-- Page Header -->
    <header class="bg-panel border-b border-white/5 px-4 sm:px-8 py-6 sm:py-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="uppercase tracking-widest text-xs text-gold font-semibold mb-2">
                    Admin
                </p>
                <h1 class="text-2xl md:text-3xl font-bold text-white">Manage Albums</h1>
            </div>
            <a href="/admin/albums/create"
                class="bg-gold text-night font-semibold px-5 py-2.5 rounded-md hover:bg-gold-dark transition text-sm">
                Add New Album
            </a>
        </div>
    </header>

    <!-- Albums Table -->
    <section class="px-4 sm:px-8 py-6 sm:py-8 flex-grow">
        <div class="bg-panel border border-white/5 rounded-lg overflow-hidden">

            <!-- Table Header -->
            <div class="hidden md:grid grid-cols-12 gap-4 px-6 py-3 text-xs uppercase tracking-wider text-slate-500 border-b border-white/5">
                <div class="col-span-1">Cover</div>
                <div class="col-span-4">Title</div>
                <div class="col-span-3">Artist</div>
                <div class="col-span-2">Year</div>
                <div class="col-span-2 text-right">Actions</div>
            </div>

            @forelse ($albums as $album)
                <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center border-b border-white/5 last:border-b-0 hover:bg-raised transition">

                    <div class="col-span-2 md:col-span-1">
                        <div class="w-10 h-10 rounded-md overflow-hidden border border-white/10 bg-night">
                            <img
                                src="{{ $album->coverUrl() }}"
                                alt="{{ $album->title }}"
                                class="w-full h-full object-cover"
                            >
                        </div>
                    </div>

                    <div class="col-span-6 md:col-span-4 break-words">
                        <p class="text-slate-100 font-medium text-sm">{{ $album->title }}</p>
                        <p class="text-xs text-slate-500 md:hidden">{{ $album->artist->name }} - {{ $album->release_year }}</p>
                    </div>

                    <div class="hidden md:block col-span-3 text-sm text-slate-400">{{ $album->artist->name }}</div>
                    <div class="hidden md:block col-span-2 text-sm text-slate-500">{{ $album->release_year }}</div>

                    <div class="col-span-4 md:col-span-2 flex items-center justify-end gap-4">
                        <a href="/admin/albums/{{ $album->id }}/edit"
                            class="text-xs max-lg:text-sm max-lg:py-2 text-slate-400 hover:text-gold transition">
                            Edit
                        </a>
                        <form class="flex" action="/admin/albums/{{ $album->id }}" method="POST"
                            onsubmit="return confirm('Delete this album?');">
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
                    No albums yet. Add your first one to get started.
                </div>
            @endforelse

        </div>
        <x-pages :items="$albums"/>
    </section>

@endsection
