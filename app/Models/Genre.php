<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueName;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Genre extends Model
{
    use HasUniqueName;

    protected $fillable = ['name', 'description'];

    public function albums(): BelongsToMany
    {
        return $this->belongsToMany(Album::class);
    }
}
