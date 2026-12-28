{{-- A user's lists. Needs $lists with albums_count, and $empty. --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-3" data-rise>
    @forelse ($lists as $list)
        <a href="/lists/{{ $list->id }}" class="flex justify-between gap-4 bg-panel border border-white/5 rounded-lg p-4 text-sm hover:border-gold/40 transition">
            <span class="text-white font-bold break-words min-w-0">{{ $list->title }}</span>
            <span class="text-slate-400 shrink-0">{{ $list->albums_count }} {{ Str::plural('album', $list->albums_count) }}</span>
        </a>
    @empty
        <p class="text-sm text-slate-400">{{ $empty }}</p>
    @endforelse
</div>
