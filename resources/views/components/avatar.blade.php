{{-- A user's picture, or their first letter. A disabled account loses its picture. Set the size with classes. --}}
@props(['user'])
@if ($user->imageUrl() && ! $user->disabled_at)
    <img src="{{ $user->imageUrl() }}" alt="" {{ $attributes->merge(['class' => 'inline-block shrink-0 rounded-full object-cover bg-deep']) }}>
@else
    <span aria-hidden="true" {{ $attributes->merge(['class' => 'inline-flex shrink-0 items-center justify-center rounded-full bg-deep border border-gold font-extrabold text-white']) }}>{{ Str::upper(Str::substr($user->username, 0, 1)) }}</span>
@endif
