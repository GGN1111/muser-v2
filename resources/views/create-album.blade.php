@extends('admin-layout')

@section('title', 'Add Album')

@section('content')

    <!-- Page Header -->
    <header class="page-head py-10">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <p class="uppercase tracking-widest text-xs text-gold font-semibold mb-3">
                Add To The Catalog
            </p>
            <h1 class="text-3xl md:text-4xl font-extrabold text-white">Log a New Album</h1>
            <p class="text-slate-400 mt-2">Add an album so the community can rate and review it.</p>
        </div>
    </header>

    <!-- Form -->
    <section class="max-w-xl mx-auto px-4 py-10 w-full flex-grow">
        <form method="POST" enctype="multipart/form-data" action="/admin/albums" class="bg-panel border border-white/5 rounded-lg p-5 sm:p-8 space-y-5">
            @csrf
            @include('form-errors')
            @include('artist-options')

            <div>
                <label for="title" class="block text-sm font-medium mb-1 text-slate-300">Title</label>
                <input type="text" id="title" name="title" required
                    value="{{ old('title') }}"
                    class="w-full bg-night border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gold focus:border-gold placeholder-slate-600"
                    placeholder="Album title">
            </div>

            <div>
                <label for="artist" class="block text-sm font-medium mb-1 text-slate-300">Artist</label>
                <input type="text" id="artist" name="artist" list="artist-options" required
                    value="{{ old('artist') }}"
                    class="w-full bg-night border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gold focus:border-gold placeholder-slate-600"
                    placeholder="Artist name">
            </div>

            <div>
                <label for="release_year" class="block text-sm font-medium mb-1 text-slate-300">Release Year</label>
                <input type="number" id="release_year" name="release_year" min="1900" max="{{ date('Y') + 1 }}" required
                    value="{{ old('release_year') }}"
                    class="w-full bg-night border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gold focus:border-gold placeholder-slate-600"
                    placeholder="e.g. 2024">
            </div>

            <div>
                <label for="cover_image_url" class="block text-sm font-medium mb-1 text-slate-300">
                    Cover Image URL <span class="text-slate-500">(optional, used when no cover is uploaded)</span>
                </label>
                <input type="text" id="cover_image_url" name="cover_image_url"
                    value="{{ old('cover_image_url') }}"
                    class="w-full bg-night border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gold focus:border-gold placeholder-slate-600"
                    placeholder="https://example.com/cover.jpg">
            </div>

            @include('image-field', ['item' => null, 'label' => 'Upload a cover'])

            @include('genre-picker')

            <button type="submit"
                class="w-full bg-gold text-night font-bold py-2.5 rounded-md hover:bg-gold-dark transition">
                Add Album
            </button>
        </form>
    </section>

@endsection
