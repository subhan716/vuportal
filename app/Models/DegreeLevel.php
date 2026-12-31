<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * A level of study, such as BS degrees, with every program offered at that level.
 */
class DegreeLevel extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'url', 'programs', 'sort_order', 'is_active'];

    protected $casts = ['programs' => 'array', 'is_active' => 'boolean'];

    /**
     * Programs are kept as "Name | address", where the address is the program's page on the Virtual University site.
     *
     * @return list<array{name: string, url: ?string}>
     */
    public function programLinks(): array
    {
        return array_map(function (string $line): array {
            $url = trim(Str::afterLast($line, '|'));

            return str_contains($line, '|') && Str::isUrl($url, ['http', 'https'])
                ? ['name' => trim(Str::beforeLast($line, '|')), 'url' => $url]
                : ['name' => $line, 'url' => null];
        }, $this->programs ?? []);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
