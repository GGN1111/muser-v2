<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 rounded-md font-semibold text-sm transition focus:outline-none focus:ring-2 bg-[#e8b647] text-[#14181c] hover:bg-[#d4a235] focus:ring-white']) }}>
    {{ $slot }}
</button>
