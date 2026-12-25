<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Finds the public URL of a photo. Uploaded files (public/storage) win over
 * files shipped with the site (public/), and missing files return null.
 */
class Photo
{
    /** Validation for an optional upload, up to 4 MB. */
    public const RULES = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];

    /** Stores an upload and removes the upload it replaces. Without one, the current path stays. */
    public static function replace(?UploadedFile $upload, ?string $current): ?string
    {
        if (! $upload) {
            return $current;
        }

        $path = $upload->store('uploads', 'public');
        if ($current && str_starts_with($current, 'uploads/')) {
            Storage::disk('public')->delete($current);
        }

        return $path;
    }

    public static function url(?string ...$paths): ?string
    {
        foreach (array_filter($paths) as $path) {
            foreach (['storage/'.$path, $path] as $candidate) {
                if (is_file(public_path($candidate))) {
                    return asset($candidate);
                }
            }
        }

        return null;
    }
}
