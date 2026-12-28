@extends('layout')

@section('title', $list->title)

@php($isOwner = auth()->id() === $list->user_id)

@section('content')

    <header class="bg-[#171b1f] border-b border-white/5 py-14">
        <div class="max-w-4xl mx-auto px-4">
            <p class="text-sm text-slate-500 mb-3">List by <a href="/users/{{ $list->user->username }}" class="text-slate-300 hover:text-[#e8b647]">{{ $list->user->name }}</a></p>
            <h1 class="text-3xl md:text-4xl font-bold text-white break-words">{{ $list->title }}</h1>
            @if ($list->description)
                <p class="text-slate-400 mt-3 whitespace-pre-line break-words">{{ $list->description }}</p>
            @endif

            <div class="flex flex-wrap items-center gap-6 mt-6 text-sm">
                <button type="button" id="copy-link" class="text-[#e8b647] hover:underline">Copy link</button>
                @if ($isOwner)
                    <a href="/lists/{{ $list->id }}/edit" class="text-slate-300 hover:text-[#e8b647] transition">Edit list</a>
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

    <section class="max-w-4xl mx-auto px-4 py-16 w-full flex-grow">
        @if (session('status'))
            <p role="status" class="text-sm text-[#e8b647] mb-6">{{ session('status') }}</p>
        @endif

        <ol class="bg-[#171b1f] border border-white/5 rounded-lg overflow-hidden">
            @forelse ($list->albums as $album)
                <li class="flex items-center gap-4 px-6 py-4 border-b border-white/5 last:border-b-0">
                    <span class="text-slate-500 text-sm w-6 text-right shrink-0">{{ $loop->iteration }}</span>
                    <img
                        src="{{ $album->coverUrl() }}"
                        alt=""
                        class="w-12 h-12 object-cover border border-white/10 rounded-sm shrink-0"
                    >
                    <div class="flex-grow min-w-0">
                        <a href="/albums/{{ $album->id }}" class="block text-sm text-slate-100 font-medium truncate hover:text-[#e8b647] transition">{{ $album->title }}</a>
                        <p class="text-xs text-slate-500 truncate">{{ $album->artist->name }}, {{ $album->release_year }}</p>
                    </div>
                    @if ($isOwner && ! $loop->first)
                        <form method="POST" action="/lists/{{ $list->id }}/albums/{{ $album->id }}/up">
                            @csrf
                            <button type="submit" aria-label="Move {{ $album->title }} up" class="text-xs text-slate-400 hover:text-[#e8b647] transition">Move up</button>
                        </form>
                    @endif
                </li>
            @empty
                <li class="px-6 py-10 text-center text-sm text-slate-500">This list has no albums yet.</li>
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

@endsection
