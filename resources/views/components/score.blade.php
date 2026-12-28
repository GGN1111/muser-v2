{{-- A score as a small record with a gold ring. Pass the number as it should be read. --}}
@props(['value'])
<span {{ $attributes->merge(['class' => 'inline-block shrink-0 w-10 h-10']) }}>
    <svg viewBox="0 0 38 38" class="w-full h-full" aria-hidden="true">
        <circle cx="19" cy="19" r="16" fill="#080711" stroke="#3f3a5e" stroke-width="4"/>
        <circle class="score-ring" cx="19" cy="19" r="16" fill="none" stroke="#e8b647" stroke-width="4" pathLength="100" stroke-dasharray="{{ $value * 20 }} 100" transform="rotate(-90 19 19)"/>
        <text x="19" y="23" text-anchor="middle" font-size="11" font-weight="800" fill="#f5f3ff">{{ $value }}</text>
    </svg>
    <span class="sr-only">{{ $value }} / 5</span>
</span>
