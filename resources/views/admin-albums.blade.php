@extends('admin-layout')

@section('title', 'Manage Albums')

@section('content')

    <!-- Page Header -->
    <header class="bg-[#171b1f] border-b border-white/5 px-8 py-8">
        <div class="flex items-center justify-between">
            <div>
                <p class="uppercase tracking-widest text-xs text-[#00e054] font-semibold mb-2">
                    Admin
                </p>
                <h1 class="text-2xl md:text-3xl font-bold text-white">Manage Albums</h1>
            </div>
            <a href="/admin/albums/create"
                class="bg-[#00e054] text-[#14181c] font-semibold px-5 py-2.5 rounded-md hover:bg-[#00c94a] transition text-sm">
                Add New Album
            </a>
        </div>
    </header>

    <!-- Albums Table -->
    <section class="px-8 py-8 flex-grow">
        <div class="bg-[#171b1f] border border-white/5 rounded-lg overflow-hidden">

            <!-- Table Header -->
            <div class="hidden md:grid grid-cols-12 gap-4 px-6 py-3 text-xs uppercase tracking-wider text-slate-500 border-b border-white/5">
                <div class="col-span-1">Cover</div>
                <div class="col-span-4">Title</div>
                <div class="col-span-3">Artist</div>
                <div class="col-span-2">Year</div>
                <div class="col-span-2 text-right">Actions</div>
            </div>

            @forelse ($albums as $album)
                <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center border-b border-white/5 last:border-b-0 hover:bg-[#1c2228] transition">

                    <div class="col-span-2 md:col-span-1">
                        <div class="w-10 h-10 rounded-md overflow-hidden border border-white/10 bg-[#14181c]">
                            <img
                                src="{{ $album->cover_image_url ?? 'https://placehold.co/100x100/1e293b/a9a9a9?text=No+Cover' }}"
                                alt="{{ $album->title }}"
                                class="w-full h-full object-cover"
                            >
                        </div>
                    </div>

                    <div class="col-span-10 md:col-span-4">
                        <p class="text-slate-100 font-medium text-sm">{{ $album->title }}</p>
                        <p class="text-xs text-slate-500 md:hidden">{{ $album->artist->name }} - {{ $album->release_year }}</p>
                    </div>

                    <div class="hidden md:block col-span-3 text-sm text-slate-400">{{ $album->artist->name }}</div>
                    <div class="hidden md:block col-span-2 text-sm text-slate-500">{{ $album->release_year }}</div>

                    <div class="col-span-12 md:col-span-2 flex justify-end gap-4 mt-2 md:mt-0">
                        <a href="/admin/albums/{{ $album->id }}/edit"
                            class="text-xs text-slate-400 hover:text-[#40bcf4] transition">
                            Edit
                        </a>
                        <form action="/admin/albums/{{ $album->id }}" method="POST"
                            onsubmit="return confirm('Delete this album?');">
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
                    No albums yet. Add your first one to get started.
                </div>
            @endforelse

        </div>
    </section>

@endsection
