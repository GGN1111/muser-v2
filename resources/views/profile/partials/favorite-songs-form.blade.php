<section id="favorites" class="scroll-mt-24">
    <h2 class="text-lg font-medium text-white">Favorite songs</h2>
    <p class="mt-1 text-sm text-slate-400">Pick up to four. They show at the top of your public profile.</p>

    @if ($songs->isEmpty())
        <p class="mt-6 text-sm text-slate-400">There are no songs to pick yet.</p>
    @else
        <form method="post" action="/profile/favorites" class="mt-6 space-y-4">
            @csrf
            @method('put')
            @for ($i = 0; $i < App\Models\User::FAVORITES; $i++)
                @php($current = $favorites->get($i))
                <div>
                    <div class="flex items-center gap-4">
                        @if ($current)
                            <x-cover :src="$current->coverUrl()" :disc="false" class="w-12 shrink-0"/>
                        @else
                            <span class="w-12 h-12 shrink-0 rounded-md border border-dashed border-slate-600"></span>
                        @endif
                        <select name="favorites[]" aria-label="Favorite {{ $i + 1 }}" class="w-full min-w-0 bg-night border border-white/10 text-slate-200 rounded-md px-3 py-2 [color-scheme:dark] focus:outline-none focus:ring-2 focus:ring-gold">
                            <option value="">None</option>
                            @foreach ($songs as $song)
                                <option value="{{ $song->id }}" @selected(old("favorites.{$i}", $current?->id) == $song->id)>{{ $song->title }} by {{ $song->artist->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <x-input-error class="mt-2" :messages="$errors->get('favorites.'.$i)"/>
                </div>
            @endfor
            <x-input-error :messages="$errors->get('favorites')"/>
            <div class="flex items-center gap-4">
                <x-primary-button>Save favorites</x-primary-button>
                @if (session('status') === 'favorites-updated')
                    <p role="status" class="text-sm text-slate-400">Saved.</p>
                @endif
            </div>
        </form>
    @endif
</section>
