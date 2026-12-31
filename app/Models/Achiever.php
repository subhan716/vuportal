<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Achiever extends Model
{
    use SoftDeletes;

    public const array TYPES = ['gold_medalist' => 'Gold medalists', 'position_holder' => 'Position holders'];

    /**
     * Drawing of a graduate, shown for anyone without a photo of their own.
     */
    public const string NO_PHOTO = 'images/achievers/no-photo.webp';

    protected $fillable = ['type', 'name', 'convocation_group', 'degree', 'cgpa', 'image_path', 'photo_focus', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    /**
     * 11 for "11th Convocation", so that later ones can be listed first.
     */
    public function convocationNumber(): int
    {
        return (int) $this->convocation_group;
    }

    public function photoPath(): string
    {
        return $this->image_path ?: self::NO_PHOTO;
    }

    /**
     * The drawing says nothing about the person, so it has no description.
     */
    public function photoAlt(): string
    {
        return $this->image_path ? "Portrait of {$this->name}" : '';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
