<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class Controller
{
    /**
     * One page of a list. Its links keep the filters, and a page past the end shows the last one.
     */
    protected function pages(Builder $query, int $perPage): LengthAwarePaginator
    {
        $items = (clone $query)->paginate($perPage);
        if ($items->isEmpty() && $items->total()) {
            $items = $query->paginate($perPage, page: $items->lastPage());
        }

        return $items->withQueryString();
    }

    /**
     * Go to a list, on the page the user came from if it was that list.
     */
    protected function toList(string $path): RedirectResponse
    {
        $previous = url()->previous();

        return redirect(str_starts_with($previous, url($path).'?') ? $previous : $path);
    }
}
