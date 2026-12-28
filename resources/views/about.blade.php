@extends('layout')

@section('title', 'About')

@section('content')

    <!-- Page Header -->
    <header class="bg-[#171b1f] border-b border-white/5 py-16">
        <div class="max-w-4xl mx-auto text-center px-4">
            <p class="uppercase tracking-widest text-xs text-[#e8b647] font-semibold mb-4">
                About Muser
            </p>
            <h1 class="text-3xl md:text-4xl font-bold text-white">Log, rate, and review music</h1>
            <p class="text-slate-400 mt-3">Built by music lovers, for music lovers.</p>
        </div>
    </header>

    <!-- Content -->
    <section class="max-w-4xl mx-auto px-4 py-16 space-y-10 flex-grow">

        <div class="bg-[#171b1f] border border-white/5 rounded-lg p-8">
            <h2 class="text-xl font-semibold mb-3 text-white">Our Story</h2>
            <p class="text-slate-400 leading-relaxed">
                Muser was inspired by Letterboxd, the popular social platform where movie fans log,
                rate, and review the films they watch. The idea was simple: why not build the same
                experience for music? Instead of logging films, Muser lets you log the songs and
                albums you listen to, rate them, and share your thoughts with a community of
                fellow listeners.
            </p>
        </div>

        <div class="bg-[#171b1f] border border-white/5 rounded-lg p-8">
            <h2 class="text-xl font-semibold mb-3 text-white">Our Mission</h2>
            <p class="text-slate-400 leading-relaxed">
                We believe great music deserves great conversation. Our mission is to give every
                listener a place to express their opinion, discover new sounds, and connect with
                a community that takes music as seriously as they do.
            </p>
        </div>

        <div class="bg-[#171b1f] border border-white/5 rounded-lg p-8">
            <h2 class="text-xl font-semibold mb-3 text-white">What Makes Us Different</h2>
            <p class="text-slate-400 leading-relaxed">
                Just like Letterboxd turned watching movies into a social, log-worthy experience,
                Muser turns listening to music into the same kind of ritual. Every rating, every
                review, and every hidden gem comes from someone who actually pressed play, not
                an algorithm.
            </p>
        </div>

    </section>

@endsection
