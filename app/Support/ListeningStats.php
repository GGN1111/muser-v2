<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Collection;

/**
 * One user's stats, worked out from their album reviews and song ratings.
 * Everything is dated by when the user first rated it.
 */
class ListeningStats
{
    /** @var Collection<int, array> Every rating the user has made */
    private Collection $all;

    /** @var Collection<int, array> Ratings in the chosen year, or all of them */
    private Collection $ratings;

    /** The year being shown, or null for all time. */
    public readonly ?int $year;

    /** @var array<int, int> Years with ratings, newest first */
    public readonly array $years;

    public function __construct(User $user, ?string $year = null)
    {
        $albums = $user->reviews()->with('album.genres')->get()->toBase()
            ->map(fn ($review) => $this->entry('album', $review, $review->album, $review->album->genres));

        // A song takes its genres from its album.
        $songs = $user->songRatings()->with('song.album.genres')->get()->toBase()
            ->map(fn ($rating) => $this->entry('song', $rating, $rating->song, $rating->song->album?->genres ?? collect()));

        $this->all = $albums->concat($songs);
        $this->years = $this->all->pluck('year')->unique()->sortDesc()->values()->all();

        // Unknown years fall back to the newest one.
        $this->year = match (true) {
            $year === 'all' => null,
            in_array((int) $year, $this->years, true) => (int) $year,
            default => $this->years[0] ?? null,
        };
        $this->ratings = $this->year ? $this->all->where('year', $this->year) : $this->all;
    }

    private function entry(string $type, $rating, $item, Collection $genres): array
    {
        return [
            'type' => $type,
            'rating' => $rating->rating,
            'year' => $rating->created_at->year,
            'month' => $rating->created_at->month,
            'artist' => $item->artist,
            'genres' => $genres,
        ];
    }

    public function albumCount(): int
    {
        return $this->ratings->where('type', 'album')->count();
    }

    public function songCount(): int
    {
        return $this->ratings->where('type', 'song')->count();
    }

    public function average(): float
    {
        return (float) $this->ratings->avg('rating');
    }

    /**
     * How often the user gave each score, 5 down to 0.5.
     */
    public function scores(): Collection
    {
        return collect(range(5, 0.5, -0.5))
            ->map(fn ($score) => $this->row("{$score} / 5", $this->ratings->where('rating', $score)));
    }

    /**
     * The artists the user rates most often.
     */
    public function topArtists(int $limit = 5): Collection
    {
        return $this->ratings
            ->groupBy(fn ($entry) => $entry['artist']->id)
            ->map(fn ($group) => $this->row($group[0]['artist']->name, $group, "/artists/{$group[0]['artist']->id}"))
            ->sortBy([['count', 'desc'], ['label', 'asc']])
            ->take($limit)
            ->values();
    }

    /**
     * The genres the user rates most often. Genres have no score of their own.
     */
    public function topGenres(int $limit = 5): Collection
    {
        return $this->ratings
            ->flatMap(fn ($entry) => $entry['genres']->map(fn ($genre) => ['genre' => $genre] + $entry))
            ->groupBy(fn ($entry) => $entry['genre']->id)
            ->map(fn ($group) => $this->row($group[0]['genre']->name, $group, "/genres/{$group[0]['genre']->id}"))
            ->sortBy([['count', 'desc'], ['label', 'asc']])
            ->take($limit)
            ->values();
    }

    /**
     * Ratings per month of the chosen year, or per year for all time.
     */
    public function timeline(): Collection
    {
        if ($this->year) {
            return collect(range(1, 12))->map(fn ($month) => $this->row(
                date('M', mktime(0, 0, 0, $month, 1)),
                $this->ratings->where('month', $month),
            ));
        }

        return $this->years === [] ? collect() : collect(range(min($this->years), max($this->years)))
            ->map(fn ($year) => $this->row((string) $year, $this->ratings->where('year', $year)));
    }

    /**
     * Whole-number axis marks from 0 to at least the highest value.
     *
     * @return array<int, int>
     */
    public static function ticks(int $highest): array
    {
        $step = 1;
        foreach ([2, 5, 10] as $next) {
            if ($highest / $step > 4) {
                $step = $next;
            }
        }
        while ($highest / $step > 4) {
            $step *= 2;
        }

        return range(0, max(1, (int) ceil($highest / $step)) * $step, $step);
    }

    private function row(string $label, Collection $entries, ?string $url = null): array
    {
        return [
            'label' => $label,
            'url' => $url,
            'count' => $entries->count(),
            'albums' => $entries->where('type', 'album')->count(),
            'songs' => $entries->where('type', 'song')->count(),
        ];
    }
}
