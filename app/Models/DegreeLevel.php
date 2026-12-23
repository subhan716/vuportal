<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * A level of study, such as BS degrees, with every program offered at that level.
 */
class DegreeLevel extends Model
{
    protected $fillable = ['name', 'url', 'programs', 'sort_order', 'is_active'];

    protected $casts = ['programs' => 'array', 'is_active' => 'boolean'];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
