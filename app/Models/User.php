<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Concerns\HasImage;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

#[Fillable(['name', 'username', 'bio', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasImage, Notifiable;

    /** How many favorite songs a profile shows. */
    public const FAVORITES = 4;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'disabled_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Accounts made without a form, such as in tinker, still get one.
        static::creating(fn (User $user) => $user->username ??= static::freeUsername($user->name));
    }

    /**
     * How usernames are stored: lower case, without the @ people may type.
     */
    public static function cleanUsername(mixed $username): string
    {
        return is_string($username) ? Str::lower(ltrim(trim($username), '@')) : '';
    }

    public static function usernameRules(?User $user = null): array
    {
        return ['required', 'string', 'min:3', 'max:30', 'regex:/\A[a-z0-9_]+\z/', Rule::unique(static::class)->ignore($user)];
    }

    /**
     * A username nobody has yet, made from a name.
     */
    public static function freeUsername(string $name): string
    {
        $base = trim(substr(Str::slug($name, '_'), 0, 24), '_');
        $base = strlen($base) < 3 ? 'user' : $base;

        for ($username = $base, $n = 2; static::where('username', $username)->exists(); $n++) {
            $username = $base.$n;
        }

        return $username;
    }

    public function albumLists()
    {
        return $this->hasMany(AlbumList::class);
    }

    /**
     * The songs on top of the profile, in the user's own order.
     */
    public function favoriteSongs()
    {
        return $this->belongsToMany(Song::class, 'favorite_songs')->withPivot('position')->orderByPivot('position');
    }

    public function songRatings()
    {
        return $this->hasMany(SongRating::class);
    }

    public function reviews()
{
    return $this->hasMany(Review::class);
}
}
