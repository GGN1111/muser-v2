@extends('layout')

@section('title', $album->title)

@section('content')

    <!-- Album Header Split -->
    <section class="flex flex-col md:flex-row border-b border-white/5">

        <!-- Cover Art -->
        <div class="w-full md:w-2/5 bg-[#171b1f] flex items-center justify-center p-8 md:p-16">
            <div class="w-full max-w-sm aspect-square rounded-lg overflow-hidden border border-white/10 shadow-2xl">
                <img
                    src="{{ $album->cover_image_url ?? 'https://placehold.co/600x600/1e293b/a9a9a9?text=No+Cover' }}"
                    alt="{{ $album->title }}"
                    class="w-full h-full object-cover"
                >
            </div>
        </div>

        <!-- Album Info -->
        <div class="w-full md:w-3/5 flex items-center px-8 py-12 md:px-16">
            <div class="max-w-lg">
                <p class="uppercase tracking-widest text-xs text-[#00e054] font-semibold mb-4">
                    Album
                </p>
                <h1 class="text-3xl md:text-5xl font-bold text-white leading-tight mb-3">
                    {{ $album->title }}
                </h1>
                <p class="text-lg text-slate-400 mb-1"><a href="/artists/{{ $album->artist_id }}" class="hover:text-[#00e054]">{{ $album->artist->name }}</a></p>
                <p class="text-sm text-slate-500 mb-4">{{ $album->release_year }}</p>
                <div class="flex flex-wrap gap-2 mb-8">
                    @foreach ($album->genres as $genre)
                        <a href="/genres/{{ $genre->id }}" class="text-xs text-slate-300 border border-white/10 rounded-md px-2.5 py-1 hover:border-[#00e054]">{{ $genre->name }}</a>
                    @endforeach
                </div>

                @if ($album->reviews->isNotEmpty())
                    <p class="text-[#ff8000] font-semibold mb-4">
                        {{ number_format($album->reviews->avg('rating'), 1) }} / 5
                        <span class="text-slate-500 text-sm font-normal">from {{ $album->reviews->count() }} {{ Str::plural('review', $album->reviews->count()) }}</span>
                    </p>
                @endif

                <a href="#review"
                    class="text-sm font-medium text-[#00e054] border border-[#00e054]/30 rounded-md inline-block px-5 py-2.5 hover:bg-[#00e054] hover:text-[#14181c] transition">
                    Rate & Review
                </a>

                @if ($myLists->isNotEmpty())
                    <form method="POST" action="/albums/{{ $album->id }}/lists" class="flex flex-wrap gap-3 mt-6">
                        @csrf
                        <select name="list_id" aria-label="List" required
                            class="min-w-0 max-w-full bg-[#14181c] border border-white/10 text-slate-200 text-sm rounded-md px-3 py-2">
                            @foreach ($myLists as $list)
                                <option value="{{ $list->id }}">{{ $list->title }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="text-sm text-slate-300 border border-slate-700 rounded-md px-4 py-2 hover:border-[#00e054] hover:text-[#00e054] transition">
                            Add to list
                        </button>
                    </form>
                @endif
            </div>
        </div>

    </section>

    <!-- Tracklist -->
    <section class="max-w-4xl mx-auto px-4 py-16 w-full flex-grow">
        <h2 class="text-xl md:text-2xl font-bold text-white mb-6">Tracklist</h2>

        <div class="bg-[#171b1f] border border-white/5 rounded-lg overflow-hidden">

            @forelse ($album->songs as $index => $song)
                <div class="flex items-center gap-4 px-6 py-4 border-b border-white/5 last:border-b-0 hover:bg-[#1c2228] transition">
                    <span class="text-slate-600 text-sm w-6 text-right">{{ $index + 1 }}</span>
                    <a href="/songs/{{ $song->id }}" class="flex-grow text-slate-100 text-sm font-medium hover:text-[#00e054]">{{ $song->title }}</a>
                    <span class="text-slate-500 text-sm">{{ $song->duration }}</span>
                </div>
            @empty
                <div class="px-6 py-10 text-center text-sm text-slate-500">
                    No tracks have been added to this album yet.
                </div>
            @endforelse

        </div>
    </section>

    @include('reviews', [
        'reviews' => $album->reviews,
        'noun' => 'album',
        'action' => "/albums/{$album->id}/reviews",
        'deletePath' => '/reviews',
        'textRequired' => true,
    ])

@endsection
