<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Database\Eloquent\Builder;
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
}
