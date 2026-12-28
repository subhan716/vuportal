<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Keeps the sort_order of a list numbered from 1.
 */
class ListOrder
{
    /**
     * Put an item at a position, where 1 is first. Siblings limit the list, such as the modules of one course.
     */
    public static function place(Model $item, int $position, ?Builder $siblings = null): void
    {
        $order = array_values(array_diff(self::ids($item, $siblings), [$item->getKey()]));
        array_splice($order, max(0, $position - 1), 0, [$item->getKey()]);

        self::save($item, $order);
        $item->refresh();
    }

    /**
     * Put some items, such as one page of a list, in a new order. They share the places they already had.
     *
     * @param  list<int>  $ids
     */
    public static function arrange(Model $model, array $ids, ?Builder $siblings = null): void
    {
        $order = self::ids($model, $siblings);
        $ids = array_values(array_intersect(array_unique($ids), $order));

        foreach (array_keys(array_intersect($order, $ids)) as $index => $place) {
            $order[$place] = $ids[$index];
        }

        self::save($model, $order);
    }

    /**
     * Move an item one place "up" or "down".
     */
    public static function step(Model $item, string $direction, ?Builder $siblings = null): void
    {
        $position = array_search($item->getKey(), self::ids($item, $siblings), true) + 1;

        self::place($item, $direction === 'up' ? $position - 1 : $position + 1, $siblings);
    }

    /**
     * @param  list<int>  $order
     */
    private static function save(Model $model, array $order): void
    {
        SearchIndex::forget();
        DB::transaction(function () use ($model, $order): void {
            foreach ($order as $index => $id) {
                $model->newQuery()->whereKey($id)->where('sort_order', '!=', $index + 1)->update(['sort_order' => $index + 1]);
            }
        });
    }

    /**
     * @return list<int>
     */
    private static function ids(Model $item, ?Builder $siblings): array
    {
        return ($siblings?->clone() ?? $item->newQuery())->orderBy('sort_order')->orderBy('id')->pluck('id')->all();
    }
}
