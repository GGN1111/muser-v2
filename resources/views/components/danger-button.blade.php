<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 rounded-md font-semibold text-sm transition focus:outline-none focus:ring-2 bg-red-600 text-white hover:bg-red-700 focus:ring-red-300']) }}>
    {{ $slot }}
</button>
