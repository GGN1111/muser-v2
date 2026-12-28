{{-- One song in a list. Its album should be loaded, for the cover. --}}
@props(['song', 'rank' => null])
<li class="relative flex items-center gap-3 sm:gap-4 px-2 sm:px-3 py-2 rounded-lg hover:bg-raised transition">
    @if ($rank)
        <span class="w-6 text-center text-lg font-extrabold text-gold shrink-0">{{ $rank }}</span>
    @endif
    <x-cover :src="$song->coverUrl()" :disc="false" class="w-12 shrink-0"/>
    <div class="flex-grow min-w-0">
        <a href="/songs/{{ $song->id }}" class="stretched block text-sm text-white font-bold truncate">{{ $song->title }}</a>
        <a href="/artists/{{ $song->artist_id }}" class="relative z-[2] inline-block max-w-full text-xs text-slate-400 truncate align-top hover:text-gold">{{ $song->artist->name }}</a>
    </div>
    @if ($song->ratings_avg_rating)
        <x-score :value="number_format($song->ratings_avg_rating, 1)"/>
    @endif
    <span class="w-10 text-right text-sm text-slate-400 tabular-nums shrink-0">{{ $song->duration }}</span>
</li>
