@extends('layout')

@section('title', $list->title)

@php($isOwner = auth()->id() === $list->user_id)
@php($canSort = $isOwner && $list->songs->count() > 1)

@section('content')

    <header class="page-head py-10">
        <div class="max-w-4xl mx-auto px-4">
            <p class="text-sm text-slate-500 mb-3">List by <a href="/users/{{ $list->user->username }}" class="text-slate-300 hover:text-gold">{{ '@'.$list->user->username }}</a></p>
            <h1 class="text-3xl md:text-4xl font-extrabold text-white break-words">{{ $list->title }}</h1>
            @if ($list->description)
                <p class="text-slate-400 mt-3 whitespace-pre-line break-words">{{ $list->description }}</p>
            @endif

            <div class="flex flex-wrap items-center gap-6 mt-6 text-sm">
                <button type="button" id="copy-link" class="text-gold hover:underline">Copy link</button>
                @if ($isOwner)
                    <a href="/lists/{{ $list->id }}/edit" class="text-slate-300 hover:text-gold transition">Edit list</a>
                @endif
                @if ($isOwner || auth()->user()?->is_admin)
                    <form method="POST" action="/lists/{{ $list->id }}" onsubmit="return confirm('Delete this list?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-slate-400 hover:text-red-500 transition">Delete list</button>
                    </form>
                @endif
            </div>
        </div>
    </header>

    <section class="max-w-4xl mx-auto px-4 py-10 w-full flex-grow">
        @if (session('status'))
            <p role="status" class="text-sm text-gold mb-6">{{ session('status') }}</p>
        @endif

        @if ($canSort)
            <p id="sort-help" class="text-sm text-slate-400 mb-3">Drag a song by its handle to move it<span class="hidden sm:inline">, or use the up and down arrow keys</span>. The order saves by itself.</p>
            <p id="order-message" role="status" class="text-sm text-gold mb-3 min-h-5"></p>
        @endif

        <ol class="bg-panel border border-white/5 rounded-lg overflow-hidden" data-rise
            @if ($canSort) id="sortable" data-url="/lists/{{ $list->id }}/order" data-token="{{ csrf_token() }}" @endif>
            @forelse ($list->songs as $song)
                <li data-song="{{ $song->id }}" data-title="{{ $song->title }}" class="flex items-center gap-3 sm:gap-4 px-3 sm:px-6 py-3 border-b border-white/5 last:border-b-0">
                    <span data-number class="text-slate-500 text-sm w-6 text-right shrink-0">{{ $loop->iteration }}</span>
                    <img
                        src="{{ $song->coverUrl() }}"
                        alt=""
                        class="w-12 h-12 object-cover border border-white/10 rounded-sm shrink-0"
                    >
                    <div class="flex-grow min-w-0">
                        <a href="/songs/{{ $song->id }}" class="block text-sm text-slate-100 font-medium truncate hover:text-gold transition">{{ $song->title }}</a>
                        <p class="text-xs text-slate-500 truncate">{{ $song->artist->name }}</p>
                    </div>
                    <span class="text-sm text-slate-400 tabular-nums shrink-0">{{ $song->duration }}</span>
                    @if ($canSort)
                        <button type="button" data-handle aria-label="Move {{ $song->title }}" aria-describedby="sort-help"
                            class="handle w-11 h-11 -my-1 -mr-2 flex items-center justify-center rounded-md text-slate-400 hover:text-gold shrink-0">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M5 9h14M5 15h14"/></svg>
                        </button>
                    @endif
                </li>
            @empty
                <li class="px-6 py-10 text-center text-sm text-slate-500">This list has no songs yet.</li>
            @endforelse
        </ol>
    </section>

    <script>
        document.getElementById('copy-link').addEventListener('click', async (event) => {
            const button = event.currentTarget;
            const link = @json(url("/lists/{$list->id}"));
            try {
                await navigator.clipboard.writeText(link);
                button.textContent = 'Link copied';
            } catch {
                // Browsers block the clipboard on plain http sites.
                window.prompt('Copy this link', link);
            }
        });
    </script>
    @if ($canSort)
        <script src="/js/sort-list.js?v={{ filemtime(public_path('js/sort-list.js')) }}"></script>
    @endif

@endsection
