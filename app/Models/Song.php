<?php

namespace App\Models;

use App\Support\CoverArt;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Song extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'artist_id',
        'duration',
        'album_id',
    ];

    // Every page that shows this also shows its artist.
    protected $with = ['artist'];

    public function artist(): BelongsTo
    {
        return $this->belongsTo(Artist::class);
    }

    /**
     * A song shows the cover of its album, or a drawn one.
     */
    public function coverUrl(): string
    {
        return $this->album?->coverUrl() ?? CoverArt::url("{$this->title} {$this->artist_id}");
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(SongRating::class);
    }

    /**
     * A song belongs to one album.
     */
    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }
}
