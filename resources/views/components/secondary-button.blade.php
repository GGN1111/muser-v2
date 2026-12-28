<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 rounded-md font-semibold text-sm transition focus:outline-none focus:ring-2 border border-slate-700 text-slate-300 hover:border-slate-500 hover:text-white focus:ring-[#e8b647]']) }}>
    {{ $slot }}
</button>
