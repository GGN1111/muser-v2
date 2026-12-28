@extends('admin-layout')

@section('title', $user->exists ? 'Edit User' : 'Add User')

@section('content')

    <header class="bg-[#171b1f] border-b border-white/5 px-8 py-8">
        <h1 class="text-2xl md:text-3xl font-bold text-white">{{ $user->exists ? 'Edit User' : 'Add User' }}</h1>
    </header>

    <section class="flex-grow flex items-start justify-center px-8 py-12">
        <form method="POST" action="/admin/users{{ $user->exists ? '/'.$user->id : '' }}"
            class="w-full max-w-xl bg-[#171b1f] border border-white/5 rounded-lg p-8 space-y-5">
            @csrf
            @if ($user->exists)
                @method('PUT')
            @endif
            @include('form-errors')

            <div>
                <label for="name" class="block text-sm font-medium mb-1 text-slate-300">Name</label>
                <input type="text" id="name" name="name" required maxlength="255" value="{{ old('name', $user->name) }}"
                    class="w-full bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#00e054]">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium mb-1 text-slate-300">Email</label>
                <input type="email" id="email" name="email" required maxlength="255" value="{{ old('email', $user->email) }}"
                    class="w-full bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#00e054]">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1 text-slate-300">{{ $user->exists ? 'New password' : 'Password' }}</label>
                <input type="password" id="password" name="password" autocomplete="new-password" @required(! $user->exists)
                    class="w-full bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#00e054]">
                <p class="text-xs text-slate-500 mt-1">At least 8 characters.{{ $user->exists ? ' Leave empty to keep the current one.' : '' }}</p>
            </div>

            @if ($user->is(auth()->user()))
                <p class="text-sm text-slate-500">This is your account, so you cannot remove your own admin access or disable it.</p>
            @else
                <label class="flex items-center gap-2 text-sm text-slate-300 cursor-pointer">
                    <input type="checkbox" name="is_admin" value="1" class="accent-[#00e054]"
                        @checked($errors->any() ? old('is_admin') : $user->is_admin)>
                    Admin: can manage everything here
                </label>
                <label class="flex items-center gap-2 text-sm text-slate-300 cursor-pointer">
                    <input type="checkbox" name="disabled" value="1" class="accent-[#00e054]"
                        @checked($errors->any() ? old('disabled') : $user->disabled_at)>
                    Disabled: cannot log in, but their reviews and lists stay
                </label>
            @endif

            <div class="flex gap-4 pt-2">
                <button type="submit"
                    class="flex-grow bg-[#00e054] text-[#14181c] font-semibold py-2.5 rounded-md hover:bg-[#00c94a] transition">
                    {{ $user->exists ? 'Save Changes' : 'Add User' }}
                </button>
                <a href="/admin/users"
                    class="flex items-center justify-center px-5 border border-slate-700 text-slate-300 font-semibold rounded-md hover:border-slate-500 hover:text-white transition">
                    Cancel
                </a>
            </div>
        </form>
    </section>

@endsection
