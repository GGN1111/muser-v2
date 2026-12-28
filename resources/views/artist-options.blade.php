{{-- Suggestions for the artist box. Typing a new name creates that artist. --}}
<datalist id="artist-options">
    @foreach (App\Models\Artist::orderBy('name')->pluck('name') as $name)
        <option value="{{ $name }}"></option>
    @endforeach
</datalist>
