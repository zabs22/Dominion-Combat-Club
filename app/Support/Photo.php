<?php

namespace App\Support;

/**
 * Finds the public URL of a photo. Uploaded files (public/storage) win over
 * files shipped with the site (public/), and missing files return null.
 */
class Photo
{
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
