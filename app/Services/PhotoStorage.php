<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PhotoStorage
{
    public const RULES = ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'];

    public const MESSAGE = 'Choose a JPG, PNG or WebP photo up to 5 MB.';

    /**
     * @return string Path of the stored photo, relative to the public folder
     *
     * @throws ValidationException When the server cannot keep the file, for example because its disk is full
     */
    public static function store(UploadedFile $photo, string $folder): string
    {
        $path = rescue(fn (): string|false => $photo->store("uploads/{$folder}", 'public'), false);

        if ($path === false) {
            Log::error("An uploaded file could not be stored in uploads/{$folder}. Check the free space and the permissions of storage/app/public.");

            throw ValidationException::withMessages(['file' => 'The website could not store this file, so nothing was changed. Try again, and if it keeps happening, tell the person who manages the server.']);
        }

        return 'storage/'.$path;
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
