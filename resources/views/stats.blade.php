@extends('layout')

@section('title', 'Your stats')

@section('content')

    <header class="bg-[#171b1f] border-b border-white/5 py-14">
        <div class="max-w-4xl mx-auto px-4">
            <a href="/dashboard" class="text-sm text-slate-400 hover:text-[#e8b647]">Dashboard</a>
            <h1 class="text-3xl md:text-4xl font-bold text-white mt-3">Your stats</h1>
            <p class="text-slate-400 mt-2">From the albums you review and the songs you rate. Only you can see this.</p>
        </div>
    </header>

    <div class="max-w-4xl mx-auto px-4 py-12 w-full flex-grow">
        @if ($stats->years === [])
            <p class="text-slate-400">
                Nothing to show yet. <a href="/albums" class="text-[#e8b647] hover:underline">Review an album</a>
                or <a href="/songs" class="text-[#e8b647] hover:underline">rate a song</a> to start.
            </p>
        @else
            <nav class="flex flex-wrap gap-x-6 gap-y-2 mb-8 text-sm" aria-label="Choose a year">
                @foreach ([...$stats->years, null] as $year)
                    <a href="/stats?year={{ $year ?? 'all' }}" @if ($stats->year === $year) aria-current="page" @endif
                        class="{{ $stats->year === $year ? 'text-white font-semibold underline underline-offset-8 decoration-2 decoration-[#e8b647]' : 'text-slate-400' }} hover:text-[#e8b647]">{{ $year ?? 'All time' }}</a>
                @endforeach
            </nav>

            <dl class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-6">
                @foreach (['Albums reviewed' => $stats->albumCount(), 'Songs rated' => $stats->songCount(), 'Average rating you give' => number_format($stats->average(), 1).' / 5'] as $label => $value)
                    <div class="bg-[#171b1f] border border-white/5 rounded-lg p-6 flex flex-col-reverse justify-end">
                        <dt class="text-sm text-slate-400 mt-1">{{ $label }}</dt>
                        <dd class="text-3xl font-semibold text-white">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>

            @php($timeline = $stats->timeline())
            @if ($timeline->count() > 1)
                @php($ticks = App\Support\ListeningStats::ticks($timeline->max('count')))
                <section class="bg-[#171b1f] border border-white/5 rounded-lg p-6 mb-6">
                    <h2 class="font-semibold text-white">{{ $stats->year ? "Ratings by month in {$stats->year}" : 'Ratings by year' }}</h2>
                    <p class="text-xs text-slate-400 mt-1 mb-6">Albums and songs, by the date you first rated them.</p>

                    <div class="flex gap-3">
                        <div class="relative h-48 w-5 text-xs text-slate-400 tabular-nums" aria-hidden="true">
                            @foreach ($ticks as $tick)
                                <span class="absolute right-0 translate-y-1/2" style="bottom: {{ $tick / end($ticks) * 100 }}%">{{ $tick }}</span>
                            @endforeach
                        </div>
                        <div class="flex-grow min-w-0">
                            <div class="relative h-48">
                                @foreach ($ticks as $tick)
                                    <div class="absolute inset-x-0 border-t border-white/10" style="bottom: {{ $tick / end($ticks) * 100 }}%"></div>
                                @endforeach
                                <ol class="absolute inset-0 flex">
                                    @foreach ($timeline as $row)
                                        <li class="chart-mark flex-1 min-w-0 h-full flex items-end justify-center rounded" tabindex="0"
                                            aria-label="{{ $row['label'] }}: {{ $row['count'] }}"
                                            data-label="{{ $row['label'] }}" data-count="{{ $row['count'] }}" data-albums="{{ $row['albums'] }}" data-songs="{{ $row['songs'] }}">
                                            <span class="chart-fill w-3/5 max-w-[24px] rounded-t bg-[#c4922a]" style="height: {{ $row['count'] / end($ticks) * 100 }}%"></span>
                                        </li>
                                    @endforeach
                                </ol>
                            </div>
                            <div class="flex mt-2 text-[11px] text-slate-400" aria-hidden="true">
                                @foreach ($timeline as $row)
                                    <span class="flex-1 min-w-0 text-center">{{ $row['label'] }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <details class="mt-6 text-sm">
                        <summary class="cursor-pointer text-slate-400 hover:text-[#e8b647]">Show as a table</summary>
                        <table class="mt-4 w-full text-left tabular-nums">
                            <thead class="text-xs text-slate-400">
                                <tr>
                                    <th scope="col" class="py-1 font-medium">{{ $stats->year ? 'Month' : 'Year' }}</th>
                                    <th scope="col" class="py-1 font-medium text-right">Albums</th>
                                    <th scope="col" class="py-1 font-medium text-right">Songs</th>
                                    <th scope="col" class="py-1 font-medium text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($timeline as $row)
                                    <tr class="border-t border-white/5">
                                        <th scope="row" class="py-1 font-normal">{{ $row['label'] }}</th>
                                        <td class="py-1 text-right">{{ $row['albums'] }}</td>
                                        <td class="py-1 text-right">{{ $row['songs'] }}</td>
                                        <td class="py-1 text-right text-white">{{ $row['count'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </details>
                </section>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @include('stat-bars', [
                    'title' => 'Top genres',
                    'note' => 'How many albums and songs you rated in each genre.',
                    'rows' => $stats->topGenres(),
                    'empty' => 'None of the music you rated has a genre yet.',
                ])
                @include('stat-bars', [
                    'title' => 'Most rated artists',
                    'note' => 'How many of their albums and songs you rated.',
                    'rows' => $stats->topArtists(),
                    'empty' => '',
                ])
                @include('stat-bars', [
                    'title' => 'How you rate',
                    'note' => 'How often you gave each score.',
                    'rows' => $stats->scores(),
                    'wide' => true,
                    'empty' => '',
                ])
            </div>

            <div id="chart-tip" role="tooltip" hidden
                class="fixed z-50 pointer-events-none bg-[#0d1114] border border-white/10 rounded-md px-3 py-2 text-xs text-slate-400 shadow-lg">
                <p class="text-sm font-semibold text-white"></p>
                <p></p>
                <p></p>
            </div>
            <style>
                .chart-mark:hover .chart-fill, .chart-mark:focus-visible .chart-fill { filter: brightness(1.25); }
                .chart-mark:focus-visible { outline: 2px solid #e8b647; outline-offset: 2px; }
            </style>
            <script>
                (() => {
                    const tip = document.getElementById('chart-tip');
                    const [value, label, split] = tip.children;
                    const plural = (n, word) => `${n} ${word}${n === '1' ? '' : 's'}`;

                    const show = (mark) => {
                        const { count, albums, songs } = mark.dataset;
                        value.textContent = plural(count, 'rating');
                        label.textContent = mark.dataset.label;
                        split.textContent = `${plural(albums, 'album')}, ${plural(songs, 'song')}`;
                        tip.hidden = false;

                        // Above the bar, kept inside the window.
                        const bar = mark.querySelector('.chart-fill').getBoundingClientRect();
                        const left = bar.left + bar.width / 2 - tip.offsetWidth / 2;
                        tip.style.left = `${Math.max(8, Math.min(left, document.documentElement.clientWidth - tip.offsetWidth - 8))}px`;
                        tip.style.top = `${Math.max(8, bar.top - tip.offsetHeight - 8)}px`;
                    };
                    const hide = () => { tip.hidden = true; };

                    document.querySelectorAll('.chart-mark').forEach((mark) => {
                        mark.addEventListener('pointerenter', () => show(mark));
                        mark.addEventListener('pointerleave', hide);
                        mark.addEventListener('focus', () => show(mark));
                        mark.addEventListener('blur', hide);
                    });
                    window.addEventListener('scroll', hide, { passive: true });
                })();
            </script>
        @endif
    </div>

@endsection
