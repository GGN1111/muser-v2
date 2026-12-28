@php($genres = App\Models\Genre::orderBy('name')->get())
@php($ticked = $errors->any() ? old('genres', []) : (isset($album) ? $album->genres->modelKeys() : []))
<fieldset>
    <legend class="text-sm font-medium mb-2 text-slate-300">Genres <span class="text-slate-500">(optional)</span></legend>
    <div class="flex flex-wrap gap-x-5 gap-y-2">
        @forelse ($genres as $genre)
            <label class="flex items-center gap-2 text-sm text-slate-300 cursor-pointer">
                <input type="checkbox" name="genres[]" value="{{ $genre->id }}" class="accent-[#00e054]" @checked(in_array($genre->id, $ticked))>
                {{ $genre->name }}
            </label>
        @empty
            <p class="text-sm text-slate-500">No genres yet. <a href="/admin/genres/create" class="text-[#00e054] hover:underline">Add one</a></p>
        @endforelse
    </div>
</fieldset>
