@extends('layout')

@section('title', $title)

@section('content')

    <section class="w-full max-w-md mx-auto px-4 py-10 flex-grow">
        <h1 class="text-3xl font-extrabold text-white mb-6">{{ $title }}</h1>

        <div class="bg-panel border border-white/5 rounded-lg p-8">
            {{ $slot }}
        </div>
    </section>

@endsection
