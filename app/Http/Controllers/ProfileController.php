<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Song;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'favorites' => $request->user()->favoriteSongs()->with('album')->get(),
            'songs' => Song::orderBy('title')->get(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->saveImageFrom($request);

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Save the songs on top of the user's profile. Empty boxes are skipped.
     */
    public function updateFavorites(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'favorites' => ['present', 'array', 'max:'.User::FAVORITES],
            'favorites.*' => ['nullable', 'integer', 'distinct', 'exists:songs,id'],
        ], [
            'favorites.*.distinct' => 'You picked this song twice.',
            'favorites.*.exists' => 'This song is not on Muser any more.',
        ]);

        $request->user()->favoriteSongs()->sync(
            collect($validated['favorites'])->filter()->values()
                ->mapWithKeys(fn ($id, $position) => [$id => ['position' => $position]])
        );

        return redirect('/profile#favorites')->with('status', 'favorites-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
