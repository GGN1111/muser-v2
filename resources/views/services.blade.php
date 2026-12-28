@extends('layout')

@section('title', 'Services')

@section('content')

    <header class="page-head py-10">
        <div class="max-w-6xl mx-auto px-4">
            <h1 class="text-3xl md:text-4xl font-extrabold text-white">Our Services</h1>
            <p class="text-slate-300 mt-2 max-w-2xl">
                Everything you need to log, rate, and review the albums and tracks you
                listen to, built for people who take their music seriously.
            </p>
        </div>
    </header>

    <section class="max-w-6xl mx-auto px-4 py-10 w-full flex-grow">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" data-rise>
            @foreach ([
                ['Album Ratings', "Rate any album on a 5-star scale, keep a personal log of everything you've listened to, and see how your taste compares to the community average.", '/albums', 'Browse albums'],
                ['Track Reviews', 'Write in-depth reviews for individual tracks, highlight standout lyrics, and share your take with fellow listeners.', '/songs', 'Browse songs'],
                ['Artist Discovery', 'Get personalized recommendations based on your ratings and see which artists are trending with other listeners.', '/artists', 'See artists'],
                ['Listening Stats', 'Track your top genres, most-rated artists, and yearly listening trends with simple, easy-to-read stats.', '/stats', 'See your stats'],
                ['Custom Lists', 'Collect albums into your own lists, put them in the order you want, and share them with a link.', '/lists', 'Explore lists'],
            ] as [$name, $text, $url, $link])
                <div class="slides relative flex flex-col bg-panel border border-white/5 rounded-lg p-6 hover:border-gold/40 transition">
                    <span class="cover w-14"><span class="disc"></span></span>
                    <h2 class="text-xl font-extrabold text-white mt-4">{{ $name }}</h2>
                    <p class="text-sm text-slate-300 mt-2 flex-grow">{{ $text }}</p>
                    <a href="{{ $url }}" class="stretched text-sm font-bold text-gold mt-4">{{ $link }}</a>
                </div>
            @endforeach
        </div>
    </section>

@endsection
