@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 [color-scheme:dark] placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-[#00e054]']) }}>
