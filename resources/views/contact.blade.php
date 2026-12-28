@extends('layout')

@section('title', 'Contact')

@section('content')

    <!-- Page Header -->
    <header class="page-head py-10">
        <div class="max-w-4xl mx-auto text-center px-4">
            <h1 class="text-3xl md:text-4xl font-extrabold text-white">Contact Us</h1>
            <p class="text-slate-400 mt-3">
                Questions, feedback, or a new artist tip? We would love to hear it.
            </p>
        </div>
    </header>

    <!-- Contact Form -->
    <section class="max-w-2xl mx-auto px-4 py-10 flex-grow w-full">
        <form action="/contact" method="POST" class="bg-panel border border-white/5 p-8 rounded-lg space-y-5">
            @csrf
            @include('form-errors')

            @if (session('status'))
                <p role="status" class="text-sm text-gold">{{ session('status') }}</p>
            @endif

            <div>
                <label for="name" class="block text-sm font-medium mb-1 text-slate-300">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                    class="w-full bg-night border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gold focus:border-gold placeholder-slate-600"
                    placeholder="Your name">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium mb-1 text-slate-300">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    class="w-full bg-night border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gold focus:border-gold placeholder-slate-600"
                    placeholder="you@example.com">
            </div>

            <div>
                <label for="message" class="block text-sm font-medium mb-1 text-slate-300">Message</label>
                <textarea id="message" name="message" rows="5" required
                    class="w-full bg-night border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gold focus:border-gold placeholder-slate-600"
                    placeholder="Tell us what's on your mind, or recommend us an album">{{ old('message') }}</textarea>
            </div>

            <button type="submit"
                class="w-full bg-gold text-night font-bold py-2.5 rounded-md hover:bg-gold-dark transition">
                Send Message
            </button>
        </form>
    </section>

@endsection
