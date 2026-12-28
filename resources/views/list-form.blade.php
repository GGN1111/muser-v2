@extends('layout')

@section('title', $list->exists ? 'Edit List' : 'New List')

@section('content')

    <header class="page-head py-10">
        <div class="max-w-2xl mx-auto px-4">
            <h1 class="text-3xl md:text-4xl font-extrabold text-white">{{ $list->exists ? 'Edit list' : 'New list' }}</h1>
            <p class="text-slate-400 mt-2">Anyone can view your list. Only you can change it.</p>
        </div>
    </header>

    <section class="max-w-2xl mx-auto px-4 py-10 w-full flex-grow">
        <form method="POST" action="{{ $list->exists ? "/lists/{$list->id}" : '/lists' }}"
            class="bg-panel border border-white/5 rounded-lg p-5 sm:p-8 space-y-5">
            @csrf
            @if ($list->exists)
                @method('PUT')
            @endif
            @include('form-errors')

            <div>
                <label for="title" class="block text-sm font-medium mb-1 text-slate-300">Title</label>
                <input type="text" id="title" name="title" required maxlength="100"
                    value="{{ old('title', $list->title) }}"
                    class="w-full bg-night border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gold">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium mb-1 text-slate-300">
                    Description <span class="text-slate-500">(optional)</span>
                </label>
                <textarea id="description" name="description" rows="3" maxlength="1000"
                    class="w-full bg-night border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gold">{{ old('description', $list->description) }}</textarea>
            </div>

            <fieldset>
                <legend class="text-sm font-medium mb-1 text-slate-300">Songs</legend>
                <p class="text-xs text-slate-500 mb-2">After saving, drag the songs to change the order.</p>
                {{-- After a mistake, use what was submitted, even if every box was unticked. --}}
                @php($ticked = $errors->any() ? old('songs', []) : $chosen)
                <input type="search" id="find-song" aria-label="Find a song or artist" placeholder="Find a song or artist"
                    class="w-full mb-2 bg-night border border-white/10 text-slate-200 text-sm rounded-md px-3 py-2 [color-scheme:dark] placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-gold">
                <div id="song-choices" class="max-h-80 overflow-y-auto border border-white/10 rounded-md divide-y divide-white/5">
                    @forelse ($songs as $song)
                        <label class="flex items-center gap-3 px-3 py-2 text-sm cursor-pointer hover:bg-raised">
                            <input type="checkbox" name="songs[]" value="{{ $song->id }}" class="accent-gold"
                                @checked(in_array($song->id, $ticked))>
                            <span class="text-slate-200">{{ $song->title }}</span>
                            <span class="text-slate-500">{{ $song->artist->name }}</span>
                        </label>
                    @empty
                        <p class="px-3 py-4 text-sm text-slate-500">There are no songs to choose from yet.</p>
                    @endforelse
                </div>
            </fieldset>

            <div class="flex gap-4 pt-2">
                <button type="submit"
                    class="flex-grow bg-gold text-night font-bold py-2.5 rounded-md hover:bg-gold-dark transition">
                    {{ $list->exists ? 'Save list' : 'Create list' }}
                </button>
                <a href="{{ $list->exists ? "/lists/{$list->id}" : '/lists' }}"
                    class="flex items-center justify-center px-5 border border-slate-700 text-slate-300 font-semibold rounded-md hover:border-slate-500 hover:text-white transition">
                    Cancel
                </a>
            </div>
        </form>
    </section>

    <script>
        // Show only the songs that match. Ticked songs stay ticked while hidden.
        const find = document.getElementById('find-song');
        const plain = (text) => text.toLowerCase().normalize('NFD').replace(/\p{M}/gu, '');
        find.addEventListener('input', () => {
            const words = plain(find.value).split(/\s+/);
            document.querySelectorAll('#song-choices label').forEach((row) => {
                row.classList.toggle('hidden', !words.every((word) => plain(row.textContent).includes(word)));
            });
        });
        find.addEventListener('keydown', (event) => event.key === 'Enter' && event.preventDefault());
    </script>

@endsection
