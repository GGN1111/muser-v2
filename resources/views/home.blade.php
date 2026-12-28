@extends('layout')

@section('title', 'Home')

@section('content')

    <!-- Hero Split-Screen -->
    <section class="flex flex-col md:flex-row border-b border-white/5">

        <div class="w-full md:w-1/2 flex items-center bg-[#14181c] px-8 py-24 md:px-16">
            <div class="max-w-lg mx-auto md:mx-0">
                <p class="uppercase tracking-widest text-xs text-[#00e054] font-semibold mb-4">
                    Welcome to Muser
                </p>
                <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight text-white">
                    Log. Rate. Review.
                </h1>
                <p class="text-lg text-slate-400 mb-8">
                    Log, rate, and review the albums you listen to. Muser is the social platform
                    for music lovers to track their listening, discover new artists, and see what
                    the community is spinning right now.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="/albums" class="bg-[#00e054] text-[#14181c] font-semibold px-6 py-3 rounded-md hover:bg-[#00c94a] transition">
                        Browse Albums
                    </a>
                    <a href="/lists" class="border border-slate-600 text-slate-200 font-semibold px-6 py-3 rounded-md hover:border-[#00e054] hover:text-[#00e054] transition">
                        Explore Lists
                    </a>
                </div>
            </div>
        </div>

        <div class="w-full md:w-1/2 bg-gradient-to-br from-[#1c2228] to-[#0d1114] flex items-center justify-center min-h-[360px] md:min-h-0 relative overflow-hidden">
            <div class="absolute inset-0 opacity-40 bg-[radial-gradient(circle_at_30%_30%,#00e05433,transparent_60%)]"></div>
            <div class="w-2/3 h-2/3 bg-[#1c2228] border border-white/10 rounded-2xl flex items-center justify-center relative z-10">
                <span class="text-slate-400 font-semibold text-lg tracking-wide">Now Spinning</span>
            </div>
        </div>

    </section>

    <!-- Popular Albums Grid -->
    <section class="max-w-6xl mx-auto px-4 py-20 w-full flex-grow">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-white">Popular Albums This Week</h2>
            <a href="/albums" class="text-sm text-[#00e054] hover:underline">View all</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
            @php
                $albums = [
                    ['title' => 'Midnight Static', 'artist' => 'Nova Haze', 'rating' => '4.5'],
                    ['title' => 'Concrete Bloom', 'artist' => 'Paper Skies', 'rating' => '4.0'],
                    ['title' => 'Slow Static', 'artist' => 'The Longwave', 'rating' => '4.8'],
                    ['title' => 'Neon Hours', 'artist' => 'Marigold Drift', 'rating' => '3.9'],
                    ['title' => 'Glass Horizon', 'artist' => 'Winter Static', 'rating' => '4.2'],
                    ['title' => 'Low Tide', 'artist' => 'Salt & Echo', 'rating' => '4.6'],
                ];
            @endphp

            @foreach ($albums as $album)
                <div class="group cursor-pointer">
                    <div class="aspect-[2/3] bg-[#171b1f] border border-white/10 rounded-lg flex items-center justify-center mb-2 group-hover:border-[#00e054] transition">
                        <span class="text-slate-500 text-xs px-2 text-center">{{ $album['title'] }}</span>
                    </div>
                    <p class="text-sm text-slate-200 font-medium truncate">{{ $album['title'] }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ $album['artist'] }}</p>
                    <p class="text-xs text-[#ff8000] mt-1">{{ $album['rating'] }} / 5</p>
                </div>
            @endforeach
        </div>
    </section>

@endsection
