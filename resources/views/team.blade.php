@extends('layout')

@section('title', 'Team')

@section('content')

    <!-- Page Header -->
    <header class="bg-[#171b1f] border-b border-white/5 py-16">
        <div class="max-w-4xl mx-auto text-center px-4">
            <p class="uppercase tracking-widest text-xs text-[#40bcf4] font-semibold mb-4">
                The People Behind Muser
            </p>
            <h1 class="text-3xl md:text-4xl font-bold text-white">Meet the Team</h1>
            <p class="text-slate-400 mt-3">The music-obsessed people building Muser.</p>
        </div>
    </header>

    <!-- Team Grid -->
    <section class="max-w-6xl mx-auto px-4 py-20 flex-grow flex items-center justify-center w-full">
        <div class="flex justify-center">
            <div class="bg-[#171b1f] border border-white/5 rounded-lg p-8 text-center hover:border-[#e8b647]/50 transition max-w-xs">
                <!-- Replace the src below with your own photo, e.g. /images/team/glenn.jpg -->
                <img src="{{ asset('glenn.png') }}" alt="Glenn Gabriel Naguimbing" class="w-28 h-28 rounded-full mx-auto mb-4 object-cover bg-purple-200">
                <h3 class="font-semibold text-lg text-white">Glenn Gabriel Naguimbing</h3>
                <p class="text-sm text-[#e8b647] mb-3">Lead Developer</p>
                <p class="text-xs text-slate-500">
                    The developer behind Muser, built for anyone who takes their music opinions
                    seriously.
                </p>
            </div>
        </div>
    </section>

@endsection
