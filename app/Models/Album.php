<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Album extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'artist',
        'release_year',
        'cover_image_url',
    ];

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
