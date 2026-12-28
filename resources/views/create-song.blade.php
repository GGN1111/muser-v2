@extends('admin-layout')

@section('title', 'Add Song')

@section('content')

    <!-- Page Header -->
    <header class="bg-[#171b1f] border-b border-white/5 py-14">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <p class="uppercase tracking-widest text-xs text-[#40bcf4] font-semibold mb-3">
                Add To The Catalog
            </p>
            <h1 class="text-3xl md:text-4xl font-bold text-white">Log a New Song</h1>
            <p class="text-slate-400 mt-2">Add a track so the community can rate and review it.</p>
        </div>
    </header>

    <!-- Form -->
    <section class="flex-grow flex items-start justify-center px-8 py-12">
        <form method="POST" action="/admin/songs"
            class="w-full max-w-xl bg-[#171b1f] border border-white/5 rounded-lg p-8 space-y-5">
            @csrf
            @include('form-errors')
            @include('artist-options')

            <div>
                <label for="title" class="block text-sm font-medium mb-1 text-slate-300">Title</label>
                <input type="text" id="title" name="title" required
                    value="{{ old('title') }}"
                    class="w-full bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e8b647] focus:border-[#e8b647] placeholder-slate-600"
                    placeholder="Track title">
            </div>

            <div>
                <label for="artist" class="block text-sm font-medium mb-1 text-slate-300">Artist</label>
                <input type="text" id="artist" name="artist" list="artist-options" required
                    value="{{ old('artist') }}"
                    class="w-full bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e8b647] focus:border-[#e8b647] placeholder-slate-600"
                    placeholder="Artist name">
            </div>

            <div>
                <label for="duration" class="block text-sm font-medium mb-1 text-slate-300">Duration</label>
                <input type="text" id="duration" name="duration" required
                    value="{{ old('duration') }}"
                    class="w-full bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e8b647] focus:border-[#e8b647] placeholder-slate-600"
                    placeholder="e.g. 3:45">
            </div>

            <div>
                <label for="album_id" class="block text-sm font-medium mb-1 text-slate-300">
                    Album <span class="text-slate-600">(optional)</span>
                </label>
                <select id="album_id" name="album_id"
                    class="w-full bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e8b647] focus:border-[#e8b647]">
                    <option value="">No album</option>
                    @foreach ($albums as $album)
                        <option value="{{ $album->id }}" @selected(old('album_id') == $album->id)>{{ $album->title }} - {{ $album->artist->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-4 pt-2">
                <button type="submit"
                    class="flex-grow bg-[#e8b647] text-[#14181c] font-semibold py-2.5 rounded-md hover:bg-[#d4a235] transition">
                    Add Song
                </button>
                <a href="/admin/songs"
                    class="flex items-center justify-center px-5 border border-slate-700 text-slate-300 font-semibold rounded-md hover:border-slate-500 hover:text-white transition">
                    Cancel
                </a>
            </div>
        </form>
    </section>

@endsection
