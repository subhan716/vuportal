<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PhotoStorage
{
    public const RULES = ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'];

    public const MESSAGE = 'Choose a JPG, PNG or WebP photo up to 5 MB.';

    /**
     * @return string Path of the stored photo, relative to the public folder
     */
    public static function store(UploadedFile $photo, string $folder): string
    {
        return 'storage/'.$photo->store("uploads/{$folder}", 'public');
    }

    /**
     * Delete an uploaded photo. Photos that came with the site are kept.
     */
    public static function delete(?string $path): void
    {
        if (Str::startsWith((string) $path, 'storage/uploads/')) {
            Storage::disk('public')->delete(Str::after($path, 'storage/'));
        }
    }
}
