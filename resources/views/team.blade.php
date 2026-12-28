@extends('layout')

@section('title', 'Team')

@section('content')

    <!-- Page Header -->
    <header class="page-head py-10">
        <div class="max-w-4xl mx-auto text-center px-4">
            <h1 class="text-3xl md:text-4xl font-extrabold text-white">Meet the Team</h1>
            <p class="text-slate-400 mt-3">The music-obsessed people building Muser.</p>
        </div>
    </header>

    <!-- Team Grid -->
    <section class="max-w-6xl mx-auto px-4 py-10 flex-grow flex items-center justify-center w-full">
        <div class="flex justify-center">
            <div class="bg-panel border border-white/5 rounded-lg p-8 text-center hover:border-gold/50 transition max-w-xs">
                <!-- Replace the src below with your own photo, e.g. /images/team/glenn.jpg -->
                <img src="{{ asset('glenn.png') }}" alt="Glenn Gabriel Naguimbing" class="w-28 h-28 rounded-full mx-auto mb-4 object-cover bg-purple-200">
                <h3 class="font-semibold text-lg text-white">Glenn Gabriel Naguimbing</h3>
                <p class="text-sm text-gold mb-3">Lead Developer</p>
                <p class="text-xs text-slate-500">
                    The developer behind Muser, built for anyone who takes their music opinions
                    seriously.
                </p>
            </div>
        </div>
    </section>

@endsection
