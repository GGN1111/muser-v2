{{-- A rating with its text, and the picture of its $user if given. $title links to $href, and with $whole so does the rest. The slot holds buttons. --}}
@props(['score', 'href', 'title', 'by' => '', 'content' => null, 'whole' => true, 'user' => null])
<article class="relative flex {{ $content ? '' : 'items-center' }} gap-4 bg-panel border border-white/5 rounded-lg p-4 hover:border-gold/40 transition">
    <x-score :value="$score"/>
    <div class="flex-grow min-w-0">
        <p class="text-sm break-words">@if ($user)<x-avatar :user="$user" class="w-6 h-6 text-xs mr-2 align-middle"/>@endif<a href="{{ $href }}" class="{{ $whole ? 'stretched' : '' }} text-white font-bold hover:text-gold">{{ $title }}</a> <span class="text-slate-400">{{ $by }}</span></p>
        @if ($content)
            <p class="text-sm text-slate-300 mt-1 whitespace-pre-line break-words">{{ $content }}</p>
        @endif
    </div>
    @if ($slot->isNotEmpty())
        <div class="relative z-[2] shrink-0">{{ $slot }}</div>
    @endif
</article>
