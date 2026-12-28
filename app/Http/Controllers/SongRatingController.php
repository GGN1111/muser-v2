<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Models\SongRating;
use App\Support\Rating;
use Illuminate\Http\Request;

class SongRatingController extends Controller
{
    /**
     * Save the user's rating. Rating the same song again updates it.
     */
    public function store(Request $request, Song $song)
    {
        $validated = $request->validate([
            'rating' => Rating::RULES,
            'content' => 'nullable|string|max:2000',
        ], Rating::MESSAGES);

        $song->ratings()->updateOrCreate(
            ['user_id' => $request->user()->id],
            ['rating' => $validated['rating'], 'content' => $validated['content'] ?? null],
        );

        return redirect("/songs/{$song->id}#reviews")->with('status', 'Your rating was saved.');
    }

    /**
     * Delete a rating. Only its author or an admin may do this.
     */
    public function destroy(Request $request, SongRating $rating)
    {
        abort_unless($rating->user_id === $request->user()->id || $request->user()->is_admin, 403);

        $rating->delete();

        return back()->with('status', 'The rating was deleted.');
    }
}
