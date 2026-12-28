<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
    @foreach ($albums as $album)
        <a href="/albums/{{ $album->id }}" class="group block min-w-0">
            <div class="aspect-square bg-[#171b1f] border border-white/10 rounded-md overflow-hidden mb-2 group-hover:border-[#00e054] transition">
                <img
                    src="{{ $album->cover_image_url ?? 'https://placehold.co/400x400/1e293b/a9a9a9?text=No+Cover' }}"
                    alt="{{ $album->title }}"
                    class="w-full h-full object-cover"
                >
            </div>
            <p class="text-sm text-slate-200 font-medium truncate">{{ $album->title }}</p>
            <p class="text-xs text-slate-500 truncate">{{ $album->artist->name }}, {{ $album->release_year }}</p>
            @if ($album->reviews_avg_rating)
                <p class="text-xs text-[#ff8000] mt-1">{{ number_format($album->reviews_avg_rating, 1) }} / 5</p>
            @endif
        </a>
    @endforeach
</div>
