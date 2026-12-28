<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\AlbumList;
use Illuminate\Http\Request;

class AlbumListController extends Controller
{
    public function index()
    {
        return view('lists', [
            'lists' => $this->pages(AlbumList::with(['user', 'albums'])->latest('id'), 24),
        ]);
    }

    public function show(AlbumList $list)
    {
        return view('show-list', ['list' => $list->load(['user', 'albums'])]);
    }

    public function create()
    {
        return $this->form(new AlbumList);
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);

        $list = $request->user()->albumLists()->create($validated);
        $list->setAlbums($validated['albums'] ?? []);

        return redirect("/lists/{$list->id}")->with('status', 'Your list was created.');
    }

    public function edit(Request $request, AlbumList $list)
    {
        $this->ownerOnly($request, $list);

        return $this->form($list);
    }

    public function update(Request $request, AlbumList $list)
    {
        $this->ownerOnly($request, $list);
        $validated = $this->validated($request);
        $chosen = array_map('intval', $validated['albums'] ?? []);

        // Albums already in the list keep their order; new ones go to the end.
        $kept = array_values(array_intersect($list->albumIds(), $chosen));
        $list->update($validated);
        $list->setAlbums([...$kept, ...$chosen]);

        return redirect("/lists/{$list->id}")->with('status', 'Your list was saved.');
    }

    /**
     * Admins may also delete a list, but not edit it.
     */
    public function destroy(Request $request, AlbumList $list)
    {
        abort_unless($list->user_id === $request->user()->id || $request->user()->is_admin, 403);

        $list->delete();

        return redirect('/lists')->with('status', 'The list was deleted.');
    }

    /**
     * Add one album to the end of a list, from the album page.
     */
    public function addAlbum(Request $request, Album $album)
    {
        $list = AlbumList::findOrFail($request->validate(['list_id' => 'required|integer'])['list_id']);
        $this->ownerOnly($request, $list);

        $list->setAlbums([...$list->albumIds(), $album->id]);

        return redirect("/lists/{$list->id}")->with('status', "{$album->title} is in your list.");
    }

    /**
     * Move an album one place up in the list.
     */
    public function moveUp(Request $request, AlbumList $list, Album $album)
    {
        $this->ownerOnly($request, $list);

        $ids = $list->albumIds();
        $index = array_search($album->id, $ids);
        abort_if($index === false, 404);

        if ($index > 0) {
            [$ids[$index - 1], $ids[$index]] = [$ids[$index], $ids[$index - 1]];
            $list->setAlbums($ids);
        }

        return redirect("/lists/{$list->id}");
    }

    private function form(AlbumList $list)
    {
        return view('list-form', [
            'list' => $list,
            'albums' => Album::orderBy('title')->get(),
            'chosen' => $list->exists ? $list->albumIds() : [],
        ]);
    }

    private function ownerOnly(Request $request, AlbumList $list): void
    {
        abort_unless($list->user_id === $request->user()->id, 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'albums' => 'nullable|array',
            'albums.*' => 'integer|exists:albums,id',
        ]);
    }
}
