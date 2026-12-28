@extends('admin-layout')

@section('title', 'Edit Album')

@section('content')

    <!-- Page Header -->
    <header class="bg-[#171b1f] border-b border-white/5 px-8 py-8">
        <p class="uppercase tracking-widest text-xs text-[#40bcf4] font-semibold mb-2">
            Admin
        </p>
        <h1 class="text-2xl md:text-3xl font-bold text-white">Edit Album</h1>
        <p class="text-slate-400 mt-1 text-sm">Update the details for "{{ $album->title }}".</p>
    </header>

    <!-- Form -->
    <section class="flex-grow flex items-start justify-center px-8 py-12">
        <form method="POST" enctype="multipart/form-data" action="/admin/albums/{{ $album->id }}"
            class="w-full max-w-xl bg-[#171b1f] border border-white/5 rounded-lg p-8 space-y-5">
            @csrf
            @method('PUT')
            @include('form-errors')
            @include('artist-options')

            <div>
                <label for="title" class="block text-sm font-medium mb-1 text-slate-300">Title</label>
                <input type="text" id="title" name="title" required
                    value="{{ old('title', $album->title) }}"
                    class="w-full bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#00e054] focus:border-[#00e054] placeholder-slate-600"
                    placeholder="Album title">
            </div>

            <div>
                <label for="artist" class="block text-sm font-medium mb-1 text-slate-300">Artist</label>
                <input type="text" id="artist" name="artist" list="artist-options" required
                    value="{{ old('artist', $album->artist->name) }}"
                    class="w-full bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#00e054] focus:border-[#00e054] placeholder-slate-600"
                    placeholder="Artist name">
            </div>

            <div>
                <label for="release_year" class="block text-sm font-medium mb-1 text-slate-300">Release Year</label>
                <input type="number" id="release_year" name="release_year" min="1900" max="{{ date('Y') + 1 }}" required
                    value="{{ old('release_year', $album->release_year) }}"
                    class="w-full bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#00e054] focus:border-[#00e054] placeholder-slate-600"
                    placeholder="e.g. 2024">
            </div>

            <div>
                <label for="cover_image_url" class="block text-sm font-medium mb-1 text-slate-300">
                    Cover Image URL <span class="text-slate-500">(optional, used when no cover is uploaded)</span>
                </label>
                <input type="text" id="cover_image_url" name="cover_image_url"
                    value="{{ old('cover_image_url', $album->cover_image_url) }}"
                    class="w-full bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#00e054] focus:border-[#00e054] placeholder-slate-600"
                    placeholder="https://example.com/cover.jpg">
            </div>

            @include('image-field', ['item' => $album, 'label' => 'Upload a cover'])

            @include('genre-picker')

            <div class="flex gap-4 pt-2">
                <button type="submit"
                    class="flex-grow bg-[#00e054] text-[#14181c] font-semibold py-2.5 rounded-md hover:bg-[#00c94a] transition">
                    Save Changes
                </button>
                <a href="/admin/albums"
                    class="flex items-center justify-center px-5 border border-slate-700 text-slate-300 font-semibold rounded-md hover:border-slate-500 hover:text-white transition">
                    Cancel
                </a>
            </div>
        </form>
    </section>

@endsection
