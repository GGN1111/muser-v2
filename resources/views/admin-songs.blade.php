@extends('admin-layout')

@section('title', 'Manage Songs')

@section('content')

    <!-- Page Header -->
    <header class="bg-[#171b1f] border-b border-white/5 px-8 py-8">
        <div class="flex items-center justify-between">
            <div>
                <p class="uppercase tracking-widest text-xs text-[#40bcf4] font-semibold mb-2">
                    Admin
                </p>
                <h1 class="text-2xl md:text-3xl font-bold text-white">Manage Songs</h1>
            </div>
            <a href="/admin/songs/create"
                class="bg-[#00e054] text-[#14181c] font-semibold px-5 py-2.5 rounded-md hover:bg-[#00c94a] transition text-sm">
                Add New Song
            </a>
        </div>
    </header>

    <!-- Songs Table -->
    <section class="px-8 py-8 flex-grow">
        <div class="bg-[#171b1f] border border-white/5 rounded-lg overflow-hidden">

            <!-- Table Header -->
            <div class="hidden md:grid grid-cols-12 gap-4 px-6 py-3 text-xs uppercase tracking-wider text-slate-500 border-b border-white/5">
                <div class="col-span-5">Title</div>
                <div class="col-span-3">Artist</div>
                <div class="col-span-2">Duration</div>
                <div class="col-span-2 text-right">Actions</div>
            </div>

            @forelse ($songs as $song)
                <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center border-b border-white/5 last:border-b-0 hover:bg-[#1c2228] transition">

                    <div class="col-span-8 md:col-span-5">
                        <p class="text-slate-100 font-medium text-sm">{{ $song->title }}</p>
                        <p class="text-xs text-slate-500 md:hidden">{{ $song->artist->name }} - {{ $song->duration }}</p>
                    </div>

                    <div class="hidden md:block col-span-3 text-sm text-slate-400">{{ $song->artist->name }}</div>
                    <div class="hidden md:block col-span-2 text-sm text-slate-500">{{ $song->duration }}</div>

                    <div class="col-span-4 md:col-span-2 flex justify-end gap-4">
                        <a href="/admin/songs/{{ $song->id }}/edit"
                            class="text-xs text-slate-400 hover:text-[#40bcf4] transition">
                            Edit
                        </a>
                        <form action="/admin/songs/{{ $song->id }}" method="POST"
                            onsubmit="return confirm('Delete this song?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-slate-400 hover:text-red-500 transition">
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
    </section>

@endsection
