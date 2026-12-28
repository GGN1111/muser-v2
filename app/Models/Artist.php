<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use App\Models\Concerns\HasUniqueName;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Artist extends Model
{
    use HasImage, HasUniqueName;

    protected $fillable = ['name', 'description'];

    protected $casts = ['image_credit' => 'array'];

    protected static function booted(): void
    {
        // The credit belongs to one photo, so it goes when the picture changes.
        static::updating(function (Artist $artist) {
            if ($artist->isDirty('image_path') && ! $artist->isDirty('image_credit')) {
                $artist->image_credit = null;
            }
        });
    }

    public function albums(): HasMany
    {
        return $this->hasMany(Album::class);
    }

    public function songs(): HasMany
    {
        return $this->hasMany(Song::class);
    }

    /**
     * The artists rated by the most people lately. Counting people first
     * stops one busy user from putting an artist on top.
     */
    public static function trending(int $days = 30, int $limit = 6): Collection
    {
        $since = now()->subDays($days);
        $albums = Review::query()->join('albums', 'albums.id', '=', 'reviews.album_id')
            ->where('reviews.created_at', '>=', $since)
            ->select('albums.artist_id', 'reviews.user_id');
        $songs = SongRating::query()->join('songs', 'songs.id', '=', 'song_ratings.song_id')
            ->where('song_ratings.created_at', '>=', $since)
            ->select('songs.artist_id', 'song_ratings.user_id');

        return static::query()
            ->joinSub($albums->unionAll($songs), 'recent', 'recent.artist_id', '=', 'artists.id')
            ->select('artists.*')
            ->selectRaw('count(distinct recent.user_id) as people_count, count(*) as recent_ratings_count')
            ->groupBy('artists.id')
            ->orderByDesc('people_count')
            ->orderByDesc('recent_ratings_count')
            ->orderBy('artists.name')
            ->take($limit)
            ->get();
    }
}
