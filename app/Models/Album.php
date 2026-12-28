<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use App\Support\CoverArt;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Album extends Model
{
    use HasFactory, HasImage;

    protected $fillable = [
        'title',
        'artist_id',
        'release_year',
        'cover_image_url',
    ];

    // Every page that shows this also shows its artist.
    protected $with = ['artist'];

    public function artist(): BelongsTo
    {
        return $this->belongsTo(Artist::class);
    }

    /**
     * The uploaded cover, else the linked one, else a drawn one.
     */
    public function coverUrl(): string
    {
        return $this->imageUrl()
            ?? $this->cover_image_url
            ?? CoverArt::url("{$this->title} {$this->artist_id}");
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class)->orderBy('name');
    }

    /**
     * An album has many songs.
     */
    public function songs(): HasMany
    {
        return $this->hasMany(Song::class);
    }
    /**
 * Show a single album's details and tracklist.
 */
    public function reviews()
{
    return $this->hasMany(Review::class);
}
}
