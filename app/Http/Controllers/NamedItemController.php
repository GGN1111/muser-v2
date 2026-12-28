<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Admin pages shared by artists and genres: both are a name and a description.
 */
abstract class NamedItemController extends Controller
{
    /** @var class-string<Model> */
    protected string $model;

    /** Singular name. Adding an "s" gives the plural and the URL. */
    protected string $noun;

    protected array $counts;

    protected bool $hasImage = false;

    public function adminIndex()
    {
        return view('admin-named-items', [
            'items' => $this->pages($this->model::withCount($this->counts)->orderBy('name')->orderBy('id'), 50),
            'counts' => $this->counts,
            'noun' => $this->noun,
        ]);
    }

    public function create()
    {
        return view('named-item-form', ['item' => new $this->model, 'noun' => $this->noun, 'hasImage' => $this->hasImage]);
    }

    public function store(Request $request)
    {
        $item = $this->model::create($this->validated($request));
        if ($this->hasImage) {
            $item->saveImageFrom($request);
        }

        return redirect("/admin/{$this->noun}s")->with('status', ucfirst($this->noun).' added.');
    }

    public function edit(int $id)
    {
        return view('named-item-form', ['item' => $this->model::findOrFail($id), 'noun' => $this->noun, 'hasImage' => $this->hasImage]);
    }

    public function update(Request $request, int $id)
    {
        $item = $this->model::findOrFail($id);
        $item->update($this->validated($request, $item));
        if ($this->hasImage) {
            $item->saveImageFrom($request);
        }

        return redirect("/admin/{$this->noun}s")->with('status', ucfirst($this->noun).' saved.');
    }

    public function destroy(int $id)
    {
        $this->model::findOrFail($id)->delete();

        return $this->toList("/admin/{$this->noun}s")->with('status', ucfirst($this->noun).' deleted.');
    }

    private function validated(Request $request, ?Model $current = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255', function (string $attribute, mixed $value, Closure $fail) use ($current) {
                $existing = $this->model::findNamed($value);
                if ($existing && ! $existing->is($current)) {
                    $fail("There is already an entry with that name.");
                }
            }],
            'description' => 'nullable|string|max:5000',
            ...($this->hasImage ? $this->model::IMAGE_RULES : []),
        ]);
    }
}
