<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Review;
use App\Support\Rating;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Save the user's review. Each user has one review per album, so
     * reviewing the same album again updates it.
     */
    public function store(Request $request, Album $album)
    {
        $validated = $request->validate([
            'rating' => Rating::RULES,
            'content' => 'required|string|max:2000',
        ], Rating::MESSAGES);

        $album->reviews()->updateOrCreate(['user_id' => $request->user()->id], $validated);

        return redirect("/albums/{$album->id}#reviews")->with('status', 'Your review was saved.');
    }

    /**
     * Delete a review. Only its author or an admin may do this.
     */
    public function destroy(Request $request, Review $review)
    {
        abort_unless($review->user_id === $request->user()->id || $request->user()->is_admin, 403);

        $review->delete();

        return back()->with('status', 'The review was deleted.');
    }
}
