@extends('layout')

@section('title', $list->exists ? 'Edit List' : 'New List')

@section('content')

    <header class="bg-[#171b1f] border-b border-white/5 py-14">
        <div class="max-w-2xl mx-auto px-4">
            <h1 class="text-3xl md:text-4xl font-bold text-white">{{ $list->exists ? 'Edit list' : 'New list' }}</h1>
            <p class="text-slate-400 mt-2">Anyone can view your list. Only you can change it.</p>
        </div>
    </header>

    <section class="max-w-2xl mx-auto px-4 py-16 w-full flex-grow">
        <form method="POST" action="{{ $list->exists ? "/lists/{$list->id}" : '/lists' }}"
            class="bg-[#171b1f] border border-white/5 rounded-lg p-8 space-y-5">
            @csrf
            @if ($list->exists)
                @method('PUT')
            @endif
            @include('form-errors')

            <div>
                <label for="title" class="block text-sm font-medium mb-1 text-slate-300">Title</label>
                <input type="text" id="title" name="title" required maxlength="100"
                    value="{{ old('title', $list->title) }}"
                    class="w-full bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#00e054]">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium mb-1 text-slate-300">
                    Description <span class="text-slate-500">(optional)</span>
                </label>
                <textarea id="description" name="description" rows="3" maxlength="1000"
                    class="w-full bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#00e054]">{{ old('description', $list->description) }}</textarea>
            </div>

            <fieldset>
                <legend class="text-sm font-medium mb-1 text-slate-300">Albums</legend>
                <p class="text-xs text-slate-500 mb-2">You can change the order after saving.</p>
                {{-- After a mistake, use what was submitted, even if every box was unticked. --}}
                @php($ticked = $errors->any() ? old('albums', []) : $chosen)
                <div class="max-h-80 overflow-y-auto border border-white/10 rounded-md divide-y divide-white/5">
                    @forelse ($albums as $album)
                        <label class="flex items-center gap-3 px-3 py-2 text-sm cursor-pointer hover:bg-[#1c2228]">
                            <input type="checkbox" name="albums[]" value="{{ $album->id }}" class="accent-[#00e054]"
                                @checked(in_array($album->id, $ticked))>
                            <span class="text-slate-200">{{ $album->title }}</span>
                            <span class="text-slate-500">{{ $album->artist->name }}</span>
                        </label>
                    @empty
                        <p class="px-3 py-4 text-sm text-slate-500">There are no albums to choose from yet.</p>
                    @endforelse
                </div>
            </fieldset>

            <div class="flex gap-4 pt-2">
                <button type="submit"
                    class="flex-grow bg-[#00e054] text-[#14181c] font-semibold py-2.5 rounded-md hover:bg-[#00c94a] transition">
                    {{ $list->exists ? 'Save list' : 'Create list' }}
                </button>
                <a href="{{ $list->exists ? "/lists/{$list->id}" : '/lists' }}"
                    class="flex items-center justify-center px-5 border border-slate-700 text-slate-300 font-semibold rounded-md hover:border-slate-500 hover:text-white transition">
                    Cancel
                </a>
            </div>
        </form>
    </section>

@endsection
