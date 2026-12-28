@extends('admin-layout')

@section('title', ($item->exists ? 'Edit ' : 'Add ').ucfirst($noun))

@section('content')

    <header class="bg-panel border-b border-white/5 px-4 sm:px-8 py-6 sm:py-8">
        <h1 class="text-2xl md:text-3xl font-extrabold text-white">{{ $item->exists ? 'Edit' : 'Add' }} {{ ucfirst($noun) }}</h1>
    </header>

    <section class="flex-grow flex items-start justify-center px-4 sm:px-8 py-6 sm:py-12">
        <form method="POST" enctype="multipart/form-data" action="/admin/{{ $noun }}s{{ $item->exists ? '/'.$item->id : '' }}"
            class="w-full max-w-xl bg-panel border border-white/5 rounded-lg p-5 sm:p-8 space-y-5">
            @csrf
            @if ($item->exists)
                @method('PUT')
            @endif
            @include('form-errors')

            <div>
                <label for="name" class="block text-sm font-medium mb-1 text-slate-300">Name</label>
                <input type="text" id="name" name="name" required maxlength="255"
                    value="{{ old('name', $item->name) }}"
                    class="w-full bg-night border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gold">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium mb-1 text-slate-300">
                    Description <span class="text-slate-500">(optional)</span>
                </label>
                <textarea id="description" name="description" rows="5" maxlength="5000"
                    class="w-full bg-night border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gold">{{ old('description', $item->description) }}</textarea>
            </div>

            @if ($hasImage)
                @include('image-field', ['label' => 'Picture'])
            @endif

            <div class="flex gap-4 pt-2">
                <button type="submit"
                    class="flex-grow bg-gold text-night font-bold py-2.5 rounded-md hover:bg-gold-dark transition">
                    {{ $item->exists ? 'Save Changes' : 'Add '.ucfirst($noun) }}
                </button>
                <a href="/admin/{{ $noun }}s"
                    class="flex items-center justify-center px-5 border border-slate-700 text-slate-300 font-semibold rounded-md hover:border-slate-500 hover:text-white transition">
                    Cancel
                </a>
            </div>
        </form>
    </section>

@endsection
