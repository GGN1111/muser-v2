@extends('admin-layout')

@section('title', 'Manage Users')

@section('content')

    <header class="bg-[#171b1f] border-b border-white/5 px-8 py-8">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl md:text-3xl font-bold text-white">Manage Users</h1>
            <a href="/admin/users/create"
                class="bg-[#e8b647] text-[#14181c] font-semibold px-5 py-2.5 rounded-md hover:bg-[#d4a235] transition text-sm">
                Add New User
            </a>
        </div>
    </header>

    <section class="px-8 py-8 flex-grow space-y-6">
        @if (session('status'))
            <p role="status" class="text-sm text-[#e8b647]">{{ session('status') }}</p>
        @endif

        <div class="bg-[#171b1f] border border-white/5 rounded-lg overflow-hidden">
            @foreach ($users as $user)
                <div class="flex items-center gap-6 px-6 py-4 border-b border-white/5 last:border-b-0 hover:bg-[#1c2228] transition">
                    <div class="flex-grow min-w-0">
                        <p class="text-slate-100 font-medium text-sm break-words">
                            <a href="/users/{{ $user->username }}" class="hover:text-[#e8b647]">{{ $user->name }}</a>
                            <span class="text-slate-400 font-normal">{{ '@'.$user->username }}</span>
                            @if ($user->is_admin)
                                <span class="text-xs text-[#e8b647] ml-2">Admin</span>
                            @endif
                            @if ($user->disabled_at)
                                <span class="text-xs text-red-400 ml-2">Disabled</span>
                            @endif
                        </p>
                        <p class="text-xs text-slate-400 break-words">{{ $user->email }}</p>
                        <p class="text-xs text-slate-500 mt-1">
                            Joined {{ $user->created_at?->format('j M Y') ?? 'unknown' }}.
                            {{ $user->reviews_count }} {{ Str::plural('review', $user->reviews_count) }},
                            {{ $user->song_ratings_count }} {{ Str::plural('song rating', $user->song_ratings_count) }},
                            {{ $user->album_lists_count }} {{ Str::plural('list', $user->album_lists_count) }}
                        </p>
                    </div>
                    <a href="/admin/users/{{ $user->id }}/edit" class="text-xs text-slate-400 hover:text-[#40bcf4] transition">Edit</a>
                </div>
            @endforeach
        </div>

        @if ($users->hasPages())
            <nav class="flex justify-between text-sm text-[#e8b647]" aria-label="Pages">
                <span>@if ($users->previousPageUrl())<a href="{{ $users->previousPageUrl() }}" class="hover:underline">Previous</a>@endif</span>
                <span>@if ($users->nextPageUrl())<a href="{{ $users->nextPageUrl() }}" class="hover:underline">Next</a>@endif</span>
            </nav>
        @endif
    </section>

@endsection
