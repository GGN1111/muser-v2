@extends('layout')

@section('title', 'Albums')

@section('content')

    <!-- Page Header -->
    <header class="page-head py-10">
        <div class="max-w-6xl mx-auto px-4">
            <h1 class="text-3xl md:text-4xl font-extrabold text-white">Albums</h1>
            <p class="text-slate-400 mt-2">Everything the community is logging, rating, and reviewing right now.</p>
        </div>
    </header>

    <!-- Albums Grid -->
    <section class="max-w-6xl mx-auto px-4 py-10 w-full flex-grow">

        @if ($albums->isEmpty())
            <p class="text-sm text-slate-400">No albums yet.</p>
        @else
            @include('album-grid', ['rate' => true])
            <x-pages :items="$albums"/>
        @endif
    </section>

@endsection
