<?php

namespace App\Services;

use App\Models\Achiever;
use App\Models\Announcement;
use App\Models\Course;
use App\Models\Event;
use App\Models\SuccessStory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Deletes items of the admin lists together with their photos.
 */
class ItemRemover
{
    /**
     * Either every item is deleted or none is. The files go last, because they cannot be brought back.
     */
    public static function delete(Model ...$items): void
    {
        $photos = array_merge(...array_map(self::photos(...), array_values($items)));

        DB::transaction(function () use ($items): void {
            foreach ($items as $item) {
                $item->delete();
            }
        });

        array_map(PhotoStorage::delete(...), $photos);
    }

    /**
     * @return list<string|null>
     */
    private static function photos(Model $item): array
    {
        return match (true) {
            $item instanceof Event => [...$item->photos()->pluck('image_path'), $item->thumbnail_path],
            $item instanceof SuccessStory => [$item->image_path, $item->photo_path],
            $item instanceof Announcement, $item instanceof Course, $item instanceof Achiever => [$item->image_path],
            default => [],
        };
    }
}
