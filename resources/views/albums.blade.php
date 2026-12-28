@extends('layout')

@section('title', 'Albums')

@section('content')

    <!-- Page Header -->
    <header class="bg-[#171b1f] border-b border-white/5 py-14">
        <div class="max-w-6xl mx-auto px-4">
            <p class="uppercase tracking-widest text-xs text-[#00e054] font-semibold mb-3">
                Browse
            </p>
            <h1 class="text-3xl md:text-4xl font-bold text-white">Albums</h1>
            <p class="text-slate-400 mt-2">Everything the community is logging, rating, and reviewing right now.</p>
        </div>
    </header>

    <!-- Albums Grid -->
    <section class="max-w-6xl mx-auto px-4 py-16 w-full flex-grow">

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
            @foreach ($albums as $album)
                <div class="group">
                    <a href="/albums/{{ $album->id }}" class="block">
                        <div class="aspect-square bg-[#171b1f] border border-white/10 rounded-md overflow-hidden mb-2 group-hover:border-[#00e054] transition">
                            <img
                                src="{{ $album->cover_image_url ?? 'https://placehold.co/400x400/1e293b/a9a9a9?text=No+Cover' }}"
                                alt="{{ $album->title }}"
                                class="w-full h-full object-cover"
                            >
                        </div>
                        <p class="text-sm text-slate-200 font-medium truncate hover:text-[#00e054] transition">{{ $album->title }}</p>
                    </a>
                    <p class="text-xs text-slate-500 truncate"><a href="/artists/{{ $album->artist_id }}" class="hover:text-[#00e054]">{{ $album->artist->name }}</a></p>
                    <p class="text-[11px] text-slate-600 mt-0.5">{{ $album->release_year }}</p>

                    @if ($album->reviews_avg_rating)
                        <p class="text-xs text-[#ff8000] mt-1">{{ number_format($album->reviews_avg_rating, 1) }} / 5</p>
                    @endif

                    <a href="/albums/{{ $album->id }}#review"
                        class="mt-2 block text-center w-full text-[11px] font-medium text-[#00e054] border border-[#00e054]/30 rounded-md py-1.5 hover:bg-[#00e054] hover:text-[#14181c] transition">
                        Rate & Review
                    </a>
                </div>
            @endforeach
        </div>

    </section>

@endsection
