<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achiever extends Model
{
    public const array TYPES = ['gold_medalist' => 'Gold medalists', 'position_holder' => 'Position holders'];

    protected $fillable = ['type', 'name', 'convocation_group', 'degree', 'cgpa', 'image_path', 'photo_focus', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    /**
     * 11 for "11th Convocation", so that later ones can be listed first.
     */
    public function convocationNumber(): int
    {
        return (int) $this->convocation_group;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
