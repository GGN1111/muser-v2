@extends('layout')

@section('title', 'Dashboard')

@section('content')

    <header class="bg-[#171b1f] border-b border-white/5 py-14">
        <div class="max-w-4xl mx-auto px-4">
            <p class="uppercase tracking-widest text-xs text-[#00e054] font-semibold mb-3">Your account</p>
            <h1 class="text-3xl md:text-4xl font-bold text-white">Hi, {{ auth()->user()->name }}</h1>
            <div class="flex gap-6 mt-4 text-sm">
                <a href="/albums" class="text-[#00e054] hover:underline">Browse albums</a>
                <a href="/profile" class="text-[#00e054] hover:underline">Edit profile</a>
            </div>
        </div>
    </header>

@endsection
