<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ResponsiveImage
{
    /**
     * Build a srcset of resized WebP copies, never larger than the original.
     *
     * @param  list<int>  $widths
     */
    public static function srcset(string $path, array $widths): ?string
    {
        $source = public_path($path);

        if (! function_exists('imagewebp') || ! is_file($source) || ! ($size = @getimagesize($source))) {
            return null;
        }

        $widths = array_unique(array_map(fn (int $width): int => min($width, $size[0]), $widths));
        $candidates = [];

        foreach ($widths as $width) {
            if ($variant = self::variant($source, $path, $width, $size)) {
                $candidates[] = asset($variant)." {$width}w";
            }
        }

        return $candidates === [] ? null : implode(', ', $candidates);
    }

    /**
     * @param  array{0: int, 1: int}  $size
     */
    private static function variant(string $source, string $path, int $width, array $size): ?string
    {
        $file = 'variants/'.md5($path.filemtime($source))."-{$width}.webp";
        $disk = Storage::disk('public');

        if ($disk->exists($file)) {
            return 'storage/'.$file;
        }

        try {
            $original = imagecreatefromstring(file_get_contents($source));
            $resized = imagescale($original, $width, (int) round($size[1] * $width / $size[0]), IMG_BICUBIC);
            imagepalettetotruecolor($resized);

            ob_start();
            $encoded = imagewebp($resized, null, 78);
            $contents = ob_get_clean();

            return $encoded && $disk->put($file, $contents) ? 'storage/'.$file : null;
        } catch (Throwable $exception) {
            Log::warning("Could not resize {$path}: {$exception->getMessage()}");

            return null;
        }
    }
}
