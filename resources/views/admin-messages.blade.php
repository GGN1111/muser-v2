@extends('admin-layout')

@section('title', 'Messages')

@section('content')

    <header class="bg-panel border-b border-white/5 px-4 sm:px-8 py-6 sm:py-8">
        <p class="uppercase tracking-widest text-xs text-gold font-semibold mb-2">Admin</p>
        <h1 class="text-2xl md:text-3xl font-bold text-white">Messages</h1>
    </header>

    <section class="px-4 sm:px-8 py-6 sm:py-8 space-y-4">
        @forelse ($messages as $message)
            <article class="bg-panel border border-white/5 rounded-lg p-6">
                <div class="flex items-center justify-between gap-4 mb-2">
                    <p class="text-sm text-slate-200 font-medium">
                        {{ $message->name }}
                        <a href="mailto:{{ $message->email }}" class="text-gold ml-2 hover:underline">{{ $message->email }}</a>
                        <span class="text-slate-500 ml-2">{{ $message->created_at->diffForHumans() }}</span>
                    </p>
                    <form method="POST" class="flex" action="/admin/messages/{{ $message->id }}" onsubmit="return confirm('Delete this message?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs max-lg:text-sm max-lg:py-2 text-slate-400 hover:text-red-500 transition">Delete</button>
                    </form>
                </div>
                <p class="text-sm text-slate-400 whitespace-pre-line break-words">{{ $message->message }}</p>
            </article>
        @empty
            <p class="text-sm text-slate-500">No messages yet.</p>
        @endforelse
    </section>

@endsection
