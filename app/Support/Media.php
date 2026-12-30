<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Resolves and stores website images. Paths beginning with "images/" are
 * bundled assets in /public; everything else lives on the public disk.
 */
class Media
{
    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        if (static::isBundled($path)) {
            return asset($path);
        }

        return asset('storage/'.ltrim($path, '/'));
    }

    public static function isBundled(?string $path): bool
    {
        return $path !== null && Str::startsWith(ltrim($path, '/'), 'images/');
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: (class_exists(\finfo::class) ? $file->extension() : 'jpg'));
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $path = trim($directory, '/').'/'.Str::limit($name, 60, '').'-'.Str::lower(Str::random(6)).'.'.$ext;

        // Write raw contents so uploads still succeed on hosts where PHP's fileinfo extension is disabled.
        Storage::disk('public')->put($path, file_get_contents($file->getRealPath()));

        return $path;
    }

    /**
     * Delete an uploaded file. Bundled theme images are never removed.
     */
    public static function delete(?string $path): void
    {
        if (blank($path) || static::isBundled($path) || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    public static function imageRules(bool $required = false): array
    {
        return [$required ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif,svg', 'max:5120'];
    }
}
