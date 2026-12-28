<?php

namespace App\Support;

use App\Models\Genre;
use App\Models\Song;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Songs a user has not rated yet, picked from the artists and genres
 * of the music they rate highly.
 */
class Recommendations
{
    /** The same artist is a stronger hint than the same genre. */
    private const ARTIST_WEIGHT = 2;

    private const PER_ARTIST = 2;

    /** @var array<int, float> Artist id => how much the user likes them */
    private array $artists = [];

    /** @var array<int, float> Genre id => how much the user likes it */
    private array $genres = [];

    public function __construct(private User $user)
    {
        foreach ($user->reviews()->with('album.genres')->get() as $review) {
            $this->learn($review->rating, $review->album->artist_id, $review->album->genres);
        }

        foreach ($user->songRatings()->with('song.album.genres')->get() as $rating) {
            $this->learn($rating->rating, $rating->song->artist_id, $this->genresOf($rating->song));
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
     * The best matches first. Each song has a "reason" to show the user.
     */
    public function songs(int $limit = 6): Collection
    {
        $likedArtists = array_keys(array_filter($this->artists, fn ($points) => $points > 0));
        $likedGenres = array_keys(array_filter($this->genres, fn ($points) => $points > 0));

        if (! $likedArtists && ! $likedGenres) {
            return collect();
        }

        $songs = Song::with('album.genres')
            ->withAvg('ratings', 'rating')
            ->whereNotIn('id', $this->user->songRatings()->select('song_id'))
            ->where(fn ($query) => $query
                ->whereIn('artist_id', $likedArtists)
                ->orWhereHas('album.genres', fn ($genre) => $genre->whereIn('genres.id', $likedGenres)))
            ->get()
            ->toBase()
            ->each(function (Song $song) {
                $song->match = $this->artistPoints($song) + $this->genresOf($song)->sum(fn ($genre) => $this->genrePoints($genre));
                $song->reason = $this->reason($song);
            })
            ->filter(fn (Song $song) => $song->match > 0)
            ->sortBy([['match', 'desc'], ['ratings_avg_rating', 'desc'], ['title', 'asc']])
            ->values();

        // Two songs per artist go first, so one favourite does not fill the row.
        $first = $songs->groupBy('artist_id')->flatMap(fn ($group) => $group->take(self::PER_ARTIST)->pluck('id'))->flip();
        [$front, $rest] = $songs->partition(fn (Song $song) => $first->has($song->id));

        return $front->concat($rest)->take($limit)->values();
    }

    /**
     * A song takes its genres from its album.
     */
    private function genresOf(Song $song): Collection
    {
        return $song->album?->genres->toBase() ?? collect();
    }

    private function artistPoints(Song $song): float
    {
        return self::ARTIST_WEIGHT * ($this->artists[$song->artist_id] ?? 0);
    }

    private function genrePoints(Genre $genre): float
    {
        return $this->genres[$genre->id] ?? 0;
    }

    /**
     * Whichever added the most to the match: the artist or one of the genres.
     */
    private function reason(Song $song): string
    {
        $genre = $this->genresOf($song)->sortByDesc(fn ($genre) => $this->genrePoints($genre))->first();

        return $genre && $this->genrePoints($genre) > $this->artistPoints($song)
            ? "Because you like {$genre->name}"
            : "Because you like {$song->artist->name}";
    }
}
