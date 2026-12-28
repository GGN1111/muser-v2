@if ($errors->any())
    <ul role="alert" class="border border-red-500/40 bg-red-500/10 text-red-300 text-sm rounded-md px-4 py-3 space-y-1">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif
