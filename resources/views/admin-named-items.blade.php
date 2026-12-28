@extends('admin-layout')

@section('title', 'Manage '.ucfirst($noun).'s')

@section('content')

    <header class="bg-panel border-b border-white/5 px-4 sm:px-8 py-6 sm:py-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl md:text-3xl font-bold text-white">Manage {{ ucfirst($noun) }}s</h1>
            <div class="flex flex-wrap sm:justify-end gap-3 text-sm font-semibold">
                @if ($missingPictures ?? 0)
                    <form action="/admin/artists/pictures" method="POST" onsubmit="this.querySelector('button').disabled = true; this.querySelector('button').textContent = 'Looking for pictures…';">
                        @csrf
                        <button type="submit" class="border border-gold text-gold px-5 py-2.5 rounded-md hover:bg-gold hover:text-night transition">Find missing pictures ({{ $missingPictures }})</button>
                    </form>
                @endif
                <a href="/admin/{{ $noun }}s/create" class="bg-gold text-night px-5 py-2.5 rounded-md hover:bg-gold-dark transition">
                    Add New {{ ucfirst($noun) }}
                </a>
            </div>
        </div>
    </header>

    <section class="px-4 sm:px-8 py-6 sm:py-8 flex-grow space-y-6">
        @include('form-errors')
        @if (session('status'))
            <p role="status" class="text-sm text-gold">{{ session('status') }}</p>
        @endif

        <div class="bg-panel border border-white/5 rounded-lg overflow-hidden">
            @forelse ($items as $item)
                <div class="flex items-center gap-6 px-6 py-4 border-b border-white/5 last:border-b-0 hover:bg-raised transition">
                    <div class="flex-grow min-w-0">
                        <p class="text-slate-100 font-medium text-sm break-words">{{ $item->name }}</p>
                        <p class="text-xs text-slate-500">
                            @foreach ($counts as $count)
                                {{ $item->{$count.'_count'} }} {{ Str::plural(Str::singular($count), $item->{$count.'_count'}) }}{{ $loop->last ? '' : ', ' }}
                            @endforeach
                        </p>
                    </div>
                    <a href="/admin/{{ $noun }}s/{{ $item->id }}/edit" class="text-xs max-lg:text-sm max-lg:py-2 text-slate-400 hover:text-gold transition">Edit</a>
                    <form class="flex" action="/admin/{{ $noun }}s/{{ $item->id }}" method="POST" onsubmit="return confirm('Delete this {{ $noun }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs max-lg:text-sm max-lg:py-2 text-slate-400 hover:text-red-500 transition">Delete</button>
                    </form>
                </div>
            @empty
                <p class="px-6 py-10 text-center text-sm text-slate-500">No {{ $noun }}s yet.</p>
            @endforelse
        </div>
        <x-pages :items="$items"/>
    </section>

@endsection
