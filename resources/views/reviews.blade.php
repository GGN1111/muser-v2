{{-- Rating form and reviews for an album or a song. --}}
<section id="reviews" class="max-w-4xl mx-auto px-4 pb-16 w-full space-y-6">
    <h2 class="text-xl md:text-2xl font-bold text-white">Reviews</h2>

    @if (session('status'))
        <p role="status" class="text-sm text-[#e8b647]">{{ session('status') }}</p>
    @endif

    @auth
        @php($mine = $reviews->firstWhere('user_id', auth()->id()))
        <form id="review" method="POST" action="{{ $action }}"
            class="bg-[#171b1f] border border-white/5 rounded-lg p-6 space-y-4">
            @csrf
            @include('form-errors')

            <div>
                <label for="rating" class="block text-sm font-medium mb-1 text-slate-300">Your rating</label>
                <select id="rating" name="rating" required
                    class="bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e8b647]">
                    <option value="">Choose</option>
                    @foreach (range(5, 1) as $stars)
                        <option value="{{ $stars }}" @selected(old('rating', $mine?->rating) == $stars)>{{ $stars }} / 5</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="content" class="block text-sm font-medium mb-1 text-slate-300">Your review @unless ($textRequired)<span class="text-slate-500">(optional)</span>@endunless</label>
                <textarea id="content" name="content" rows="4" maxlength="2000" @required($textRequired)
                    class="w-full bg-[#14181c] border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e8b647]">{{ old('content', $mine?->content) }}</textarea>
            </div>

            <button type="submit"
                class="bg-[#e8b647] text-[#14181c] font-semibold px-5 py-2.5 rounded-md hover:bg-[#d4a235] transition">
                {{ $mine ? 'Update review' : 'Post review' }}
            </button>
        </form>
    @else
        <p id="review" class="text-sm text-slate-400">
            <a href="/login" class="text-[#e8b647] hover:underline">Log in to rate</a> and review this {{ $noun }}.
        </p>
    @endauth

    @forelse ($reviews as $review)
        <article class="bg-[#171b1f] border border-white/5 rounded-lg p-6">
            <div class="flex items-center justify-between gap-4 mb-2">
                <p class="text-sm text-slate-200 font-medium">
                    <a href="/users/{{ $review->user->username }}" class="hover:text-[#e8b647]">{{ $review->user->name }}
                        <span class="text-slate-400 font-normal">{{ '@'.$review->user->username }}</span></a>
                    <span class="text-[#ff8000] ml-2">{{ $review->rating }} / 5</span>
                </p>
                @if (auth()->user()?->is_admin || $review->user_id === auth()->id())
                    <form method="POST" action="{{ $deletePath }}/{{ $review->id }}" onsubmit="return confirm('Delete this review?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-slate-400 hover:text-red-500 transition">Delete</button>
                    </form>
                @endif
            </div>
            @if ($review->content)
                <p class="text-sm text-slate-400 whitespace-pre-line break-words">{{ $review->content }}</p>
            @endif
        </article>
    @empty
        <p class="text-sm text-slate-500">No reviews yet. Be the first.</p>
    @endforelse
</section>
