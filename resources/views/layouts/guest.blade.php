@extends('layout')

@section('title', $title)

@section('content')

    <section class="w-full max-w-md mx-auto px-4 py-16 flex-grow">
        <h1 class="text-3xl font-bold text-white mb-6">{{ $title }}</h1>

        <div class="bg-[#171b1f] border border-white/5 rounded-lg p-8">
            {{ $slot }}
        </div>
    </section>

@endsection
