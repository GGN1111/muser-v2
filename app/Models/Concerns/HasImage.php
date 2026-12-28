<?php

namespace App\Models\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * An uploaded picture, stored on the public disk with its path in image_path.
 */
trait HasImage
{
    /** 2 MB is also PHP's default upload limit. */
    public const IMAGE_RULES = [
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'remove_image' => 'nullable|boolean',
    ];

    protected static function bootHasImage(): void
    {
        // Files that nothing points to any more are deleted.
        static::updated(function (self $model) {
            if ($model->wasChanged('image_path') && $model->getOriginal('image_path')) {
                Storage::disk('public')->delete($model->getOriginal('image_path'));
            }
        });

        static::deleted(function (self $model) {
            if ($model->image_path) {
                Storage::disk('public')->delete($model->image_path);
            }
        });
    }

    /**
     * Store the uploaded picture, or remove the current one if asked.
     */
    public function saveImageFrom(Request $request): void
    {
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
            $this->image_path = $path ?: throw new RuntimeException('The image could not be stored.');
        } elseif ($request->boolean('remove_image')) {
            $this->image_path = null;
        }

        $this->save();
    }

    /**
     * Store a picture that was not uploaded, such as a downloaded cover.
     */
    public function saveImage(string $bytes, string $extension): void
    {
        $path = 'images/'.Str::random(40).'.'.$extension;
        Storage::disk('public')->put($path, $bytes) ?: throw new RuntimeException('The image could not be stored.');
        $this->image_path = $path;
        $this->save();
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? asset('storage/'.$this->image_path) : null;
    }
}
