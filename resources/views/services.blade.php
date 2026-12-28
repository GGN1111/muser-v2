{{-- What people can do on Muser. Part of the home page. --}}
<section id="services" class="scroll-mt-20 max-w-6xl mx-auto px-4 py-10 w-full">
    <h2 class="text-2xl font-extrabold text-white mb-5">Muser lets you…</h2>
    <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3" data-rise>
        @foreach ([
            ['/songs', 'Rate songs and albums by dropping the needle on a record, in half points up to 5',
                '<circle cx="13" cy="19" r="10"/><circle cx="13" cy="19" r="3"/><path d="M27 4v11l-7 5"/><circle cx="27" cy="4" r="1.5"/>'],
            ['/albums', 'Write a review, or only leave a score, and read what other listeners think',
                '<path d="M5 27l2-7L22 5l5 5-15 15-7 2zM18 9l5 5M18 28h9"/>'],
            ['/artists', 'Discover trending artists, and get songs picked from the music you rate highly',
                '<circle cx="16" cy="16" r="12"/><path d="M21 11l-3 7-7 3 3-7 7-3z"/>'],
            ['/stats', 'See your top genres, your most rated artists and how your year in music went',
                '<path d="M4 28h24M8 28V18M16 28V6M24 28V13" />'],
            ['/lists', 'Collect albums into lists, put them in your own order and share them with a link',
                '<path d="M13 8h15M13 16h15M13 24h15"/><circle cx="5.5" cy="8" r="1.5"/><circle cx="5.5" cy="16" r="1.5"/><circle cx="5.5" cy="24" r="1.5"/>'],
            ['/profile', 'Show your four favorite songs on a profile with your own picture and bio',
                '<path d="M16 27S4 20 4 12a6.5 6.5 0 0 1 12-3.5A6.5 6.5 0 0 1 28 12c0 8-12 15-12 15z"/>'],
        ] as [$url, $text, $icon])
            <li class="flex">
                <a href="{{ $url }}" class="group flex items-center gap-4 w-full rounded-lg bg-raised p-5 text-slate-200 hover:bg-gold hover:text-night focus-visible:bg-gold focus-visible:text-night">
                    <svg viewBox="0 0 32 32" class="w-10 h-10 shrink-0 text-gold group-hover:text-night group-focus-visible:text-night" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icon !!}</svg>
                    <span class="text-sm font-semibold leading-snug">{{ $text }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</section>
