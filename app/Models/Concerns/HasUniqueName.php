<?php

namespace App\Models\Concerns;

trait HasUniqueName
{
    /**
     * Find a record by name, ignoring upper and lower case.
     */
    public static function findNamed(string $name): ?static
    {
        return static::where('name', $name)
            ->orWhereRaw('lower(name) = ?', [mb_strtolower($name)])
            ->first();
    }

    /**
     * Find a record by name, or create it.
     */
    public static function named(string $name): static
    {
        return static::findNamed($name) ?? static::create(['name' => $name]);
    }
}
