@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-[#00e054]']) }}>
        {{ $status }}
    </div>
@endif
