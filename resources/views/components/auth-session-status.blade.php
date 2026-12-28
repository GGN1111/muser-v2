@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-[#e8b647]']) }}>
        {{ $status }}
    </div>
@endif
