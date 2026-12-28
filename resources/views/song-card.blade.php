{{-- One song with its cover. Pass $note for a line under the artist. --}}
<a href="/songs/{{ $song->id }}" class="group block min-w-0">
    <div class="aspect-square bg-[#171b1f] border border-white/10 rounded-lg overflow-hidden mb-2 group-hover:border-[#e8b647] transition">
        <img src="{{ $song->coverUrl() }}" alt="" class="w-full h-full object-cover">
    </div>
    <p class="text-sm text-slate-200 font-medium truncate">{{ $song->title }}</p>
    <p class="text-xs text-slate-500 truncate">{{ $song->artist->name }}</p>
    @if ($note ?? null)
        <p class="text-xs text-slate-400 mt-1">{{ $note }}</p>
    @elseif ($song->ratings_count)
        <p class="text-xs text-[#ff8000] mt-1">{{ number_format($song->ratings_avg_rating, 1) }} / 5</p>
    @endif
</a>
