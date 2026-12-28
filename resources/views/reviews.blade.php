{{--
    Rating form and reviews for an album or a song. $cover is the picture on
    the record. An album also passes its $tracks.
--}}
<section id="reviews" class="scroll-mt-20 max-w-6xl mx-auto px-4 py-10 w-full flex-grow">
    @if (session('status'))
        <p role="status" class="text-sm font-bold text-gold mb-5">{{ session('status') }}</p>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-10 gap-y-10 items-start">
        <div class="min-w-0">
            <h2 class="text-2xl font-extrabold text-white mb-4">Drop the needle</h2>
            @auth
                @php($mine = $reviews->firstWhere('user_id', auth()->id()))
                <form id="review" method="POST" action="{{ $action }}"
                    class="scroll-mt-24 bg-panel border border-white/5 rounded-lg p-5 space-y-5">
                    @csrf
                    @include('form-errors')

                    @include('rating-input', ['value' => old('rating', $mine?->rating ?? 0)])

                    <div>
                        <label for="content" class="block text-sm font-bold mb-1 text-slate-300">Your review <span class="text-slate-400 font-normal">(optional)</span></label>
                        <textarea id="content" name="content" rows="3" maxlength="2000"
                            class="w-full bg-night border border-white/10 text-slate-200 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gold">{{ old('content', $mine?->content) }}</textarea>
                    </div>

                    <button type="submit" class="bg-gold text-night font-bold px-5 py-2.5 rounded-md hover:bg-gold-dark">
                        {{ $mine ? 'Update rating' : 'Save rating' }}
                    </button>
                </form>
            @else
                <div id="review" class="scroll-mt-24 flex items-center gap-5 bg-panel border border-white/5 rounded-lg p-5">
                    <span class="cover w-24 shrink-0"><span class="disc spin"></span></span>
                    <p class="text-slate-300"><a href="/login" class="text-gold font-bold hover:underline">Log in to rate</a> and review this {{ $noun }}.</p>
                </div>
            @endauth
        </div>

        <div class="min-w-0 space-y-10">
            @isset($tracks)
                <div>
                    <h2 class="text-2xl font-extrabold text-white mb-4">Tracklist</h2>
                    <ol>
                        @forelse ($tracks as $track)
                            <li class="relative flex items-center gap-4 px-3 py-2.5 rounded-lg text-sm hover:bg-raised transition">
                                <span class="w-5 text-right font-bold text-gold tabular-nums">{{ $loop->iteration }}</span>
                                <a href="/songs/{{ $track->id }}" class="stretched flex-grow min-w-0 text-white font-bold break-words">{{ $track->title }}</a>
                                <span class="text-slate-400 tabular-nums">{{ $track->duration }}</span>
                            </li>
                        @empty
                            <li class="text-sm text-slate-400">No tracks have been added to this album yet.</li>
                        @endforelse
                    </ol>
                </div>
            @endisset

            <div>
                <h2 class="text-2xl font-extrabold text-white mb-4">Reviews</h2>
                <div class="space-y-3" data-rise>
                    @forelse ($reviews as $review)
                        <x-review-item :score="$review->rating" :href="'/users/'.$review->user->username" :title="$review->user->name"
                            :by="'@'.$review->user->username" :content="$review->content" :whole="false" :user="$review->user">
                            @if (auth()->user()?->is_admin || $review->user_id === auth()->id())
                                <form method="POST" action="{{ $deletePath }}/{{ $review->id }}" onsubmit="return confirm('Delete this review?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-slate-400 hover:text-red-400">Delete</button>
                                </form>
                            @endif
                        </x-review-item>
                    @empty
                        <p class="text-sm text-slate-400">No reviews yet. Be the first.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
