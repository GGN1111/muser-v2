<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

class AlbumList extends Model
{
    protected $fillable = ['title', 'description'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The albums in this list, in the order the owner chose.
     */
    public function albums(): BelongsToMany
    {
        return $this->belongsToMany(Album::class, 'album_list_items')
            ->withPivot('position')
            ->orderByPivot('position');
    }

    /**
     * Save the albums in exactly this order.
     */
    public function setAlbums(array $albumIds): void
    {
        $items = [];
        foreach (array_values(array_unique(array_map('intval', $albumIds))) as $index => $id) {
            $items[$id] = ['position' => $index + 1];
        }

        DB::transaction(fn () => $this->albums()->sync($items));
    }

    /**
     * Album ids in list order.
     */
    public function albumIds(): array
    {
        return $this->albums()->pluck('albums.id')->all();
    }
}
