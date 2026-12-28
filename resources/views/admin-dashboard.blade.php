@extends('admin-layout')

@section('title', 'Dashboard')

@section('content')

    <header class="bg-[#171b1f] border-b border-white/5 px-8 py-8">
        <p class="uppercase tracking-widest text-xs text-[#e8b647] font-semibold mb-2">Admin</p>
        <h1 class="text-2xl md:text-3xl font-bold text-white">Dashboard</h1>
    </header>

    <section class="px-8 py-8 grid grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($stats as $label => $count)
            <div class="bg-[#171b1f] border border-white/5 rounded-lg p-6">
                <p class="text-3xl font-bold text-white">{{ $count }}</p>
                <p class="text-sm text-slate-500 mt-1">{{ $label }}</p>
            </div>
        @endforeach
    </section>

@endsection
