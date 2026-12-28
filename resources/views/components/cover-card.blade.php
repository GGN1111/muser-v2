{{-- A song or an album in a grid. $score is an average, $note a line under the artist, $rate a link to the rating form. --}}
@props(['item', 'href', 'score' => null, 'note' => null, 'rate' => null])
<div class="slides relative min-w-0">
    <x-cover :src="$item->coverUrl()"/>
    <div class="flex items-start justify-between gap-2 mt-2.5">
        <div class="min-w-0">
            <a href="{{ $href }}" class="stretched block text-sm text-white font-bold truncate">{{ $item->title }}</a>
            <a href="/artists/{{ $item->artist_id }}" class="relative z-[2] block text-xs text-slate-400 truncate hover:text-gold">{{ $item->artist->name }}</a>
            @if ($note)
                <p class="text-xs text-slate-300 mt-0.5">{{ $note }}</p>
            @endif
        </div>
        @if ($score)
            <x-score :value="number_format($score, 1)" class="!w-9 !h-9"/>
        @endif
    </div>
    @if ($rate)
        <a href="{{ $rate }}" class="relative z-[2] block mt-2 text-center text-xs font-bold text-gold border border-gold/30 rounded-md py-1.5 hover:bg-gold hover:text-night">Rate & Review</a>
    @endif
</div>
