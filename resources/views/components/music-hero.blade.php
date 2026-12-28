{{-- The top of a song or album page. The slot goes under the artist. --}}
@use('App\Support\Rating')
@props(['kind', 'item', 'ratings', 'noun' => 'rating'])
<header class="tinted">
    <img src="{{ $item->coverUrl() }}" alt="" class="tint">
    <div class="max-w-6xl mx-auto px-4 py-10 flex flex-wrap items-center gap-x-10 gap-y-7">
        <x-cover :src="$item->coverUrl()" :alt="$item->title" :disc="false" class="w-44 md:w-56 shrink-0"/>
        <div class="flex-1 min-w-[15rem]">
            <p class="text-sm font-bold text-gold">{{ $kind }}</p>
            <h1 class="text-3xl md:text-5xl font-extrabold text-white leading-tight mt-1 break-words">{{ $item->title }}</h1>
            <p class="text-lg text-slate-200 mt-1"><a href="/artists/{{ $item->artist_id }}" class="hover:text-gold">{{ $item->artist->name }}</a></p>
            {{ $slot }}
        </div>
        @if ($ratings->isNotEmpty())
            <div class="w-full sm:w-64 shrink-0">
                <p class="text-slate-200">
                    <span aria-hidden="true"><span data-count-up class="text-5xl font-extrabold text-white tabular-nums">{{ number_format($ratings->avg('rating'), 1) }}</span> / 5</span>
                    <span class="sr-only">{{ number_format($ratings->avg('rating'), 1) }} / 5</span>
                    <span class="text-sm">from {{ $ratings->count() }} {{ Str::plural($noun, $ratings->count()) }}</span>
                </p>
                @php($spread = Rating::spread($ratings))
                <div class="flex items-end gap-1 h-16 mt-4" role="img" aria-label="Votes: {{ collect($spread)->filter()->map(fn ($count, $score) => "{$count} for {$score}")->implode(', ') }}">
                    @foreach ($spread as $score => $count)
                        <span class="vote" data-tip="{{ $score }} / 5: {{ $count }} {{ Str::plural('vote', $count) }}"><span class="grow-y {{ $count ? '' : 'opacity-30' }}" style="height: {{ $count / max($spread) * 100 }}%"></span></span>
                    @endforeach
                </div>
                <p class="flex justify-between text-xs text-slate-200 mt-1" aria-hidden="true"><span>0.5</span><span>5</span></p>
            </div>
        @endif
    </div>
</header>
