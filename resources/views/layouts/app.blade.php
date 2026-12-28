@extends('layout')

@section('title', $title)

@section('content')

    <header class="page-head py-10">
        <div class="max-w-4xl mx-auto px-4">
            <h1 class="text-3xl md:text-4xl font-extrabold text-white">{{ $title }}</h1>
        </div>
    </header>

    {{ $slot }}

    {{-- Alpine runs the pop-up and the "Saved" messages. --}}
    @vite('resources/js/app.js')

@endsection
