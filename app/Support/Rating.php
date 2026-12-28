<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * The scores people can give: half steps from 0.5 to 5.
 */
class Rating
{
    public const RULES = ['required', 'numeric', 'between:0.5,5', 'multiple_of:0.5'];

    public const MESSAGES = [
        'rating.required' => 'Choose a rating first.',
        'rating.*' => 'Choose a rating from 0.5 to 5, in half steps.',
    ];

    /** One word or two for each half step, starting at 0.5. */
    public const WORDS = [
        'Unplayable', 'Skip it', 'Rough', 'Not for me', "It's okay",
        'Decent', 'Good', 'Love it', 'Nearly perfect', 'On repeat',
    ];

    /**
     * How many people gave each score, from 0.5 up to 5.
     *
     * @return array<string, int>
     */
    public static function spread(Collection $ratings): array
    {
        $counts = $ratings->countBy(fn ($rating) => (string) $rating->rating);

        return collect(range(1, 10))->mapWithKeys(fn ($half) => [(string) ($half / 2) => $counts->get((string) ($half / 2), 0)])->all();
    }
}
