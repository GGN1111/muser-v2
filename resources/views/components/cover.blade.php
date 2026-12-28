{{-- A cover, with a record behind it that slides out inside a "slides" element. --}}
@props(['src', 'alt' => '', 'disc' => true, 'spin' => false])
<span {{ $attributes->merge(['class' => 'cover']) }}>
    @if ($disc)
        <span class="disc {{ $spin ? 'spin' : '' }}"></span>
    @endif
    <img src="{{ $src }}" alt="{{ $alt }}">
</span>
