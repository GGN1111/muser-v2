<?php

namespace App\Support;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Song;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Finds albums, songs and artists. Every word has to appear in the title or
 * the artist's name. Capitals and accents do not matter, which a database
 * LIKE cannot promise, so the names are compared here.
 */
class Search
{
    /** @var array<int, string> */
    private array $words;

    public function __construct(public readonly string $text)
    {
        $this->words = preg_split('/\s+/u', self::plain($text), -1, PREG_SPLIT_NO_EMPTY);
    }

    public function isEmpty(): bool
    {
        return $this->words === [];
    }

    public function albums(): Collection
    {
        return $this->matches(Album::withAvg('reviews', 'rating'), 'title');
    }

    public function songs(): Collection
    {
        return $this->matches(Song::with('album')->withAvg('ratings', 'rating'), 'title');
    }

    public function artists(): Collection
    {
        return $this->matches(Artist::withCount(['albums', 'songs']), 'name');
    }

    /**
     * Names that start with the search come first, then by name.
     */
    private function matches(Builder $query, string $field): Collection
    {
        if ($this->isEmpty()) {
            return collect();
        }

        $start = implode(' ', $this->words);

        return $query->get()->toBase()
            ->filter(fn ($item) => Str::containsAll(
                self::plain($item->$field.' '.($field === 'title' ? $item->artist->name : '')),
                $this->words,
            ))
            ->sortBy(fn ($item) => [! str_starts_with(self::plain($item->$field), $start), self::plain($item->$field)])
            ->values();
    }

    /**
     * Lower case without accents. Text that has no plain form stays as it is.
     */
    private static function plain(string $text): string
    {
        $letters = preg_replace('/\p{Mn}/u', '', \Normalizer::normalize($text, \Normalizer::FORM_D) ?: $text);

        return mb_strtolower($letters);
    }
}
