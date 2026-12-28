<?php

namespace App\Support;

use App\Models\Album;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Albums a user has not reviewed yet, picked from the artists and genres
 * of the music they rate highly.
 */
class Recommendations
{
    /** The same artist is a stronger hint than the same genre. */
    private const ARTIST_WEIGHT = 2;

    /** @var array<int, float> Artist id => how much the user likes them */
    private array $artists = [];

    /** @var array<int, float> Genre id => how much the user likes it */
    private array $genres = [];

    public function __construct(private User $user)
    {
        foreach ($user->reviews()->with('album.genres')->get() as $review) {
            $this->learn($review->rating, $review->album->artist_id, $review->album->genres);
        }

        // A song takes its genres from its album.
        foreach ($user->songRatings()->with('song.album.genres')->get() as $rating) {
            $this->learn($rating->rating, $rating->song->artist_id, $rating->song->album?->genres ?? collect());
        }
    }

    /**
     * Above 3 counts for, below 3 counts against, 3 changes nothing.
     */
    private function learn(float $rating, int $artistId, Collection $genres): void
    {
        $points = $rating - 3;
        $this->artists[$artistId] = ($this->artists[$artistId] ?? 0) + $points;

        foreach ($genres as $genre) {
            $this->genres[$genre->id] = ($this->genres[$genre->id] ?? 0) + $points;
        }
    }

    /**
     * The best matches first. Each album has a "reason" to show the user.
     */
    public function albums(int $limit = 6): Collection
    {
        $likedArtists = array_keys(array_filter($this->artists, fn ($points) => $points > 0));
        $likedGenres = array_keys(array_filter($this->genres, fn ($points) => $points > 0));

        if (! $likedArtists && ! $likedGenres) {
            return collect();
        }

        return Album::with('genres')
            ->withAvg('reviews', 'rating')
            ->whereNotIn('id', $this->user->reviews()->select('album_id'))
            ->where(fn ($query) => $query
                ->whereIn('artist_id', $likedArtists)
                ->orWhereHas('genres', fn ($genre) => $genre->whereIn('genres.id', $likedGenres)))
            ->get()
            ->toBase()
            ->each(function (Album $album) {
                $album->match = $this->artistPoints($album) + $album->genres->sum(fn ($genre) => $this->genres[$genre->id] ?? 0);
                $album->reason = $this->reason($album);
            })
            ->filter(fn (Album $album) => $album->match > 0)
            ->sortBy([['match', 'desc'], ['reviews_avg_rating', 'desc'], ['title', 'asc']])
            ->take($limit)
            ->values();
    }

    private function artistPoints(Album $album): float
    {
        return self::ARTIST_WEIGHT * ($this->artists[$album->artist_id] ?? 0);
    }

    /**
     * Whichever added the most to the match: the artist or one of the genres.
     */
    private function reason(Album $album): string
    {
        $genre = $album->genres->sortByDesc(fn ($genre) => $this->genres[$genre->id] ?? 0)->first();

        return $genre && ($this->genres[$genre->id] ?? 0) > $this->artistPoints($album)
            ? "Because you like {$genre->name}"
            : "Because you like {$album->artist->name}";
    }
}
