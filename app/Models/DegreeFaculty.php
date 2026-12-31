<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A faculty of Virtual University, with the subjects and degree levels it offers.
 */
class DegreeFaculty extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'slug', 'photo_path', 'photo_alt', 'photo_focus', 'poster_path', 'subjects', 'levels', 'sort_order', 'is_active'];

    protected $casts = ['subjects' => 'array', 'levels' => 'array', 'is_active' => 'boolean'];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
