{{-- An artist in a grid. The slot is the line under the name. --}}
@use('App\Support\CoverArt')
@props(['artist', 'rank' => null])
<a href="/artists/{{ $artist->id }}" class="flex items-center gap-4 min-w-0 h-full bg-panel border border-white/5 rounded-lg p-4 hover:border-gold/40 transition">
    @if ($rank)
        <span class="w-5 text-center text-xl font-extrabold text-gold">{{ $rank }}</span>
    @endif
    <img src="{{ $artist->imageUrl() ?? CoverArt::url($artist->name) }}" alt="" class="w-14 h-14 object-cover [object-position:50%_20%] rounded-full shrink-0">
    <span class="min-w-0">
        <span class="block font-bold text-white break-words">{{ $artist->name }}</span>
        <span class="block text-xs text-slate-400 mt-0.5">{{ $slot }}</span>
    </span>
</a>
