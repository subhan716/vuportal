<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class UniqueSlug
{
    /**
     * Deleted items keep their address, so that they can be restored.
     *
     * @param  class-string<Model>  $model
     */
    public static function for(string $model, string $title): string
    {
        $base = Str::slug($title) ?: Str::kebab(class_basename($model));
        $slug = $base;

        for ($number = 2; $model::withTrashed()->where('slug', $slug)->exists(); $number++) {
            $slug = "{$base}-{$number}";
        }

        return $slug;
    }
}
