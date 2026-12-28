{{-- Horizontal bars. Needs $title, $note, $rows and $empty. Pass $wide to fill the row. --}}
@php($highest = max(1, $rows->max('count') ?? 0))
<section class="bg-[#171b1f] border border-white/5 rounded-lg p-6 min-w-0 {{ ($wide ?? false) ? 'md:col-span-2' : '' }}">
    <h2 class="font-semibold text-white">{{ $title }}</h2>
    <p class="text-xs text-slate-400 mt-1 mb-5">{{ $note }}</p>

    @if ($rows->isEmpty())
        <p class="text-sm text-slate-400">{{ $empty }}</p>
    @else
        <ul class="space-y-1">
            @foreach ($rows as $row)
                <li class="chart-mark grid grid-cols-[7rem_1fr] items-center gap-3 text-sm py-1 rounded" tabindex="0"
                    data-label="{{ $row['label'] }}" data-count="{{ $row['count'] }}" data-albums="{{ $row['albums'] }}" data-songs="{{ $row['songs'] }}">
                    @if ($row['url'])
                        <a href="{{ $row['url'] }}" class="truncate text-slate-300 hover:text-[#e8b647]">{{ $row['label'] }}</a>
                    @else
                        <span class="text-slate-300">{{ $row['label'] }}</span>
                    @endif
                    <span class="flex items-center gap-2 min-w-0 pr-8">
                        <span class="chart-fill h-3 rounded-r bg-[#c4922a] shrink-0" style="width: {{ round($row['count'] / $highest * 100, 2) }}%"></span>
                        <span class="text-slate-300 tabular-nums">{{ $row['count'] }}</span>
                    </span>
                </li>
            @endforeach
        </ul>
    @endif
</section>
