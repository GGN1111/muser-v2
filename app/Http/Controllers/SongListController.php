<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Models\SongList;
use Illuminate\Http\Request;

class SongListController extends Controller
{
    public function index()
    {
        return view('lists', [
            'lists' => $this->pages(SongList::with(['user', 'songs.album'])->latest('id'), 24),
        ]);
    }

    public function show(SongList $list)
    {
        return view('show-list', ['list' => $list->load(['user', 'songs.album'])]);
    }

    public function create()
    {
        return $this->form(new SongList);
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);

        $list = $request->user()->songLists()->create($validated);
        $list->setSongs($validated['songs'] ?? []);

        return redirect("/lists/{$list->id}")->with('status', 'Your list was created.');
    }

    public function edit(Request $request, SongList $list)
    {
        $this->ownerOnly($request, $list);

        return $this->form($list);
    }

    public function update(Request $request, SongList $list)
    {
        $this->ownerOnly($request, $list);
        $validated = $this->validated($request);
        $chosen = array_map('intval', $validated['songs'] ?? []);

        // Songs already in the list keep their order; new ones go to the end.
        $kept = array_values(array_intersect($list->songIds(), $chosen));
        $list->update($validated);
        $list->setSongs([...$kept, ...$chosen]);

        return redirect("/lists/{$list->id}")->with('status', 'Your list was saved.');
    }

    /**
     * Admins may also delete a list, but not edit it.
     */
    public function destroy(Request $request, SongList $list)
    {
        abort_unless($list->user_id === $request->user()->id || $request->user()->is_admin, 403);

        $list->delete();

        return redirect('/lists')->with('status', 'The list was deleted.');
    }

    /**
     * Add one song to the end of a list, from the song page.
     */
    public function addSong(Request $request, Song $song)
    {
        $list = SongList::findOrFail($request->validate(['list_id' => 'required|integer'])['list_id']);
        $this->ownerOnly($request, $list);

        $list->setSongs([...$list->songIds(), $song->id]);

        return redirect("/lists/{$list->id}")->with('status', "{$song->title} is in your list.");
    }

    /**
     * Save the order after a song was dragged. This never adds or removes songs:
     * ones added meanwhile, in another tab, go to the end.
     */
    public function reorder(Request $request, SongList $list)
    {
        $this->ownerOnly($request, $list);
        $order = array_map('intval', $request->validate(['songs' => 'required|array', 'songs.*' => 'integer'])['songs']);

        $ids = $list->songIds();
        $list->setSongs([...array_intersect($order, $ids), ...$ids]);

        return response()->noContent();
    }

    private function form(SongList $list)
    {
        $chosen = $list->exists ? $list->songIds() : [];

        return view('list-form', [
            'list' => $list,
            // What is in the list comes first
            'songs' => Song::orderBy('title')->orderBy('id')->get()->sortBy(fn (Song $song) => ! in_array($song->id, $chosen)),
            'chosen' => $chosen,
        ]);
    }

    private function ownerOnly(Request $request, SongList $list): void
    {
        abort_unless($list->user_id === $request->user()->id, 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'songs' => 'nullable|array',
            'songs.*' => 'integer|exists:songs,id',
        ]);
    }
}
