{{-- Links to the other pages of a list. A phone only shows "Page 2 of 5" in the middle. --}}
@props(['items'])
@if ($items->hasPages())
    @php($button = 'rounded-md px-3.5 py-2')
    <nav class="flex items-center justify-between sm:justify-center gap-2 mt-10 text-sm font-bold" aria-label="Pages">
        @if ($items->previousPageUrl())
            <a href="{{ $items->previousPageUrl() }}" rel="prev" class="{{ $button }} bg-panel text-slate-300 hover:text-gold">Previous</a>
        @else
            <span class="{{ $button }} text-slate-600" aria-hidden="true">Previous</span>
        @endif

        <span class="sm:hidden font-normal text-slate-400">Page {{ $items->currentPage() }} of {{ $items->lastPage() }}</span>
        <span class="hidden sm:flex items-center gap-2">
            @foreach ($items->onEachSide(1)->linkCollection()->slice(1, -1) as $link)
                @if ($link['active'])
                    <span class="{{ $button }} bg-gold text-night" aria-current="page">{{ $link['label'] }}</span>
                @elseif ($link['url'])
                    <a href="{{ $link['url'] }}" aria-label="Page {{ $link['label'] }}" class="{{ $button }} bg-panel text-slate-300 hover:text-gold">{{ $link['label'] }}</a>
                @else
                    <span class="px-1 text-slate-500" aria-hidden="true">&hellip;</span>
                @endif
            @endforeach
        </span>

        @if ($items->nextPageUrl())
            <a href="{{ $items->nextPageUrl() }}" rel="next" class="{{ $button }} bg-panel text-slate-300 hover:text-gold">Next</a>
        @else
            <span class="{{ $button }} text-slate-600" aria-hidden="true">Next</span>
        @endif
    </nav>
@endif
