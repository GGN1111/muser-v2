{{-- Picture upload. Pass the album or artist as $item when editing one. --}}
<div>
    <label for="image" class="block text-sm font-medium mb-1 text-slate-300">
        {{ $label }} <span class="text-slate-500">(optional)</span>
    </label>
    @if ($item?->imageUrl())
        <div class="flex items-center gap-4 mb-3">
            <img src="{{ $item->imageUrl() }}" alt="Current picture" class="w-20 h-20 object-cover rounded-md border border-white/10">
            <label class="flex items-center gap-2 text-sm text-slate-300 cursor-pointer">
                <input type="checkbox" name="remove_image" value="1" class="accent-[#e8b647]"> Remove this picture
            </label>
        </div>
    @endif
    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
        class="block w-full text-sm text-slate-400 file:mr-4 file:rounded-md file:border-0 file:bg-[#1c2228] file:px-4 file:py-2 file:text-slate-200">
    <p class="text-xs text-slate-500 mt-1">JPG, PNG or WebP, up to 2 MB.</p>
</div>
