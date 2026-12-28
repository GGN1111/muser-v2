@extends('layout')

@section('title', 'Contact')

@section('content')

    <!-- Page Header -->
    <header class="bg-[#171b1f] border-b border-white/5 py-16">
        <div class="max-w-4xl mx-auto text-center px-4">
            <p class="uppercase tracking-widest text-xs text-[#ff8000] font-semibold mb-4">
                Get In Touch
            </p>
            <h1 class="text-3xl md:text-4xl font-bold text-white">Contact Us</h1>
            <p class="text-slate-400 mt-3">
                Questions, feedback, or a new artist tip? We would love to hear it.
            </p>
        </div>
    </header>

    <!-- Contact Form -->
    <section class="max-w-2xl mx-auto px-4 py-16 flex-grow w-full">
        <form action="/contact" method="POST" class="bg-[#171b1f] border border-white/5 p-8 rounded-lg space-y-5">
            @csrf
            @include('form-errors')

            @if (session('status'))
                <p role="status" class="text-sm text-[#e8b647]">{{ session('status') }}</p>
            @endif

            <div>
                <label for="name" class="block text-sm font-medium mb-1 text-slate-300">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                    class="w-full bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e8b647] focus:border-[#e8b647] placeholder-slate-600"
                    placeholder="Your name">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium mb-1 text-slate-300">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    class="w-full bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e8b647] focus:border-[#e8b647] placeholder-slate-600"
                    placeholder="you@example.com">
            </div>

            <div>
                <label for="message" class="block text-sm font-medium mb-1 text-slate-300">Message</label>
                <textarea id="message" name="message" rows="5" required
                    class="w-full bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e8b647] focus:border-[#e8b647] placeholder-slate-600"
                    placeholder="Tell us what's on your mind, or recommend us an album">{{ old('message') }}</textarea>
            </div>

            <button type="submit"
                class="w-full bg-[#e8b647] text-[#14181c] font-semibold py-2.5 rounded-md hover:bg-[#d4a235] transition">
                Send Message
            </button>
        </form>
    </section>

@endsection
