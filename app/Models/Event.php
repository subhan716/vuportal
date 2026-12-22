<?php

namespace App\Models;

use App\Services\TextRepair;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['title', 'subtitle', 'slug', 'thumbnail_path', 'description', 'legacy_path', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function photos()
    {
        return $this->hasMany(EventPhoto::class)->orderBy('sort_order');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    /**
     * Preferred cover photo, falling back to the first gallery photo and then the thumbnail.
     */
    public function coverPath(): string
    {
        return config('portal.event_covers')[$this->slug] ?? $this->photos->first()?->image_path ?? $this->thumbnail_path;
    }

    /**
     * First full sentence-length paragraph of the write-up, skipping repeated title lines.
     */
    public function summary(int $length = 160): string
    {
        $paragraph = collect(preg_split('/\R+/', (string) $this->description))
            ->map(fn (string $line): string => trim(TextRepair::encoding($line)))
            ->first(fn (string $line): bool => mb_strlen($line) > 100);

        return TextRepair::excerpt($paragraph ?? $this->subtitle ?? '', $length);
    }
}
