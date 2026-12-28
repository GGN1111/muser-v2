@extends('admin-layout')

@section('title', 'Manage '.ucfirst($noun).'s')

@section('content')

    <header class="bg-[#171b1f] border-b border-white/5 px-8 py-8">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl md:text-3xl font-bold text-white">Manage {{ ucfirst($noun) }}s</h1>
            <a href="/admin/{{ $noun }}s/create"
                class="bg-[#e8b647] text-[#14181c] font-semibold px-5 py-2.5 rounded-md hover:bg-[#d4a235] transition text-sm">
                Add New {{ ucfirst($noun) }}
            </a>
        </div>
    </header>

    <section class="px-8 py-8 flex-grow space-y-6">
        @include('form-errors')
        @if (session('status'))
            <p role="status" class="text-sm text-[#e8b647]">{{ session('status') }}</p>
        @endif

        <div class="bg-[#171b1f] border border-white/5 rounded-lg overflow-hidden">
            @forelse ($items as $item)
                <div class="flex items-center gap-6 px-6 py-4 border-b border-white/5 last:border-b-0 hover:bg-[#1c2228] transition">
                    <div class="flex-grow min-w-0">
                        <p class="text-slate-100 font-medium text-sm break-words">{{ $item->name }}</p>
                        <p class="text-xs text-slate-500">
                            @foreach ($counts as $count)
                                {{ $item->{$count.'_count'} }} {{ Str::plural(Str::singular($count), $item->{$count.'_count'}) }}{{ $loop->last ? '' : ', ' }}
                            @endforeach
                        </p>
                    </div>
                    <a href="/admin/{{ $noun }}s/{{ $item->id }}/edit" class="text-xs text-slate-400 hover:text-[#40bcf4] transition">Edit</a>
                    <form action="/admin/{{ $noun }}s/{{ $item->id }}" method="POST" onsubmit="return confirm('Delete this {{ $noun }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-slate-400 hover:text-red-500 transition">Delete</button>
                    </form>
                </div>
            @empty
                <p class="px-6 py-10 text-center text-sm text-slate-500">No {{ $noun }}s yet.</p>
            @endforelse
        </div>
    </section>

@endsection
