<?php

namespace App\Support;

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
}
