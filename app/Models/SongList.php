<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

class SongList extends Model
{
    protected $fillable = ['title', 'description'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The songs in this list, in the order the owner chose.
     */
    public function songs(): BelongsToMany
    {
        return $this->belongsToMany(Song::class, 'song_list_items')
            ->withPivot('position')
            ->orderByPivot('position');
    }

    /**
     * Save the songs in exactly this order.
     */
    public function setSongs(array $songIds): void
    {
        $items = [];
        foreach (array_values(array_unique(array_map('intval', $songIds))) as $index => $id) {
            $items[$id] = ['position' => $index + 1];
        }

        DB::transaction(fn () => $this->songs()->sync($items));
    }

    /**
     * Song ids in list order.
     */
    public function songIds(): array
    {
        return $this->songs()->pluck('songs.id')->all();
    }
}
