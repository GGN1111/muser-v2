@extends('layout')

@section('title', $artist->name)

@section('content')

    @php($picture = $artist->imageUrl() ?? App\Support\CoverArt::url($artist->name))
    <header class="tinted">
        <img src="{{ $picture }}" alt="" class="tint">
        <div class="max-w-6xl mx-auto px-4 py-10 flex flex-wrap items-center gap-x-8 gap-y-6">
            <img src="{{ $picture }}" alt="{{ $artist->imageUrl() ? $artist->name : '' }}" class="w-36 h-36 md:w-44 md:h-44 object-cover [object-position:50%_20%] rounded-full">
            <div class="flex-1 min-w-[15rem]">
                <p class="text-sm font-bold text-gold">Artist</p>
                <h1 class="text-3xl md:text-5xl font-extrabold text-white leading-tight mt-1 break-words">{{ $artist->name }}</h1>
                @if ($artist->description)
                    <p class="text-slate-200 mt-3 max-w-2xl whitespace-pre-line break-words">{{ $artist->description }}</p>
                @endif
                @if ($credit = $artist->image_credit)
                    <p class="text-xs text-slate-300 mt-3 break-words">
                        Photo: <a href="{{ $credit['source'] }}" rel="noopener" class="underline hover:text-gold">{{ $credit['author'] }}</a>,
                        @if ($credit['license_url'])<a href="{{ $credit['license_url'] }}" rel="noopener" class="underline hover:text-gold">{{ $credit['license'] }}</a>@else{{ $credit['license'] }}@endif, Wikimedia Commons
                    </p>
                @endif
            </div>
        </div>
    </header>

    <section class="max-w-6xl mx-auto px-4 py-10 w-full flex-grow space-y-10">
        <div>
            <h2 class="text-xl font-extrabold text-white mb-4">Songs</h2>
            @if ($songs->isEmpty())
                <p class="text-sm text-slate-400">No songs yet.</p>
            @else
                <ol data-rise>
                    @foreach ($songs as $song)
                        <x-song-row :song="$song"/>
                    @endforeach
                </ol>
            @endif
        </div>

        <div>
            <h2 class="text-xl font-extrabold text-white mb-4">Albums</h2>
            @if ($albums->isEmpty())
                <p class="text-sm text-slate-500">No albums yet.</p>
            @else
                @include('album-grid')
            @endif
        </div>
    </section>

@endsection
