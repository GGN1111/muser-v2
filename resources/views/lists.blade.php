@extends('layout')

@section('title', 'Lists')

@section('content')

    <!-- Page Header -->
    <header class="bg-[#171b1f] border-b border-white/5 py-14">
        <div class="max-w-6xl mx-auto px-4">
            <p class="uppercase tracking-widest text-xs text-[#ff8000] font-semibold mb-3">
                Browse
            </p>
            <h1 class="text-3xl md:text-4xl font-bold text-white">Lists</h1>
            <p class="text-slate-400 mt-2">Community-curated rankings, rotations, and playlists worth digging into.</p>
        </div>
    </header>

    <!-- Lists Grid -->
    <section class="max-w-6xl mx-auto px-4 py-16 w-full flex-grow">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $lists = [
                    [
                        'title' => 'Top 100 Albums of the 2020s',
                        'curator' => 'mara_r',
                        'count' => 100,
                        'description' => 'The definitive ranking of the decade so far, updated every quarter.',
                        'accent' => '#00e054',
                    ],
                    [
                        'title' => 'Rainy Day Rotation',
                        'curator' => 'deelistens',
                        'count' => 24,
                        'description' => 'Slow, atmospheric records for grey mornings and empty rooms.',
                        'accent' => '#40bcf4',
                    ],
                    [
                        'title' => 'Debut Albums That Changed Everything',
                        'curator' => 'kjwrites',
                        'count' => 42,
                        'description' => 'First records so strong they redefined an entire genre.',
                        'accent' => '#ff8000',
                    ],
                    [
                        'title' => 'Late Night Drive Songs',
                        'curator' => 'northbound',
                        'count' => 30,
                        'description' => 'Tracks built for empty highways and half-open windows.',
                        'accent' => '#40bcf4',
                    ],
                    [
                        'title' => 'Underrated Gems of 2024',
                        'curator' => 'salt_and_echo',
                        'count' => 18,
                        'description' => 'Records that deserved a lot more attention than they got.',
                        'accent' => '#00e054',
                    ],
                    [
                        'title' => 'Best Album Closers Ever',
                        'curator' => 'winterlight',
                        'count' => 50,
                        'description' => 'Final tracks that stick with you long after the record ends.',
                        'accent' => '#ff8000',
                    ],
                ];
            @endphp

            @foreach ($lists as $list)
                <div class="bg-[#171b1f] border border-white/5 rounded-lg p-6 hover:border-[#00e054]/40 transition flex flex-col">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-[11px] uppercase tracking-wider font-semibold" style="color: {{ $list['accent'] }}">
                            {{ $list['count'] }} entries
                        </span>
                        <span class="text-xs text-slate-500">by {{ '@'.$list['curator'] }}</span>
                    </div>
                    <h2 class="text-lg font-semibold text-white mb-2">{{ $list['title'] }}</h2>
                    <p class="text-sm text-slate-400 flex-grow">{{ $list['description'] }}</p>
                    <div class="flex gap-1 mt-5">
                        <div class="w-8 h-11 bg-[#1c2228] border border-white/10 rounded-sm"></div>
                        <div class="w-8 h-11 bg-[#1c2228] border border-white/10 rounded-sm"></div>
                        <div class="w-8 h-11 bg-[#1c2228] border border-white/10 rounded-sm"></div>
                        <div class="w-8 h-11 bg-[#1c2228] border border-white/10 rounded-sm flex items-center justify-center text-[10px] text-slate-500">
                            +{{ $list['count'] - 3 }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </section>

@endsection
