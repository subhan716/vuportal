<?php

namespace App\Services;

use App\Models\Achiever;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\ContactInquiry;
use App\Models\Course;
use App\Models\DegreeFaculty;
use App\Models\DegreeLevel;
use App\Models\Event;
use App\Models\FacultyMember;
use App\Models\ImportantDate;
use App\Models\Slider;
use App\Models\SuccessStory;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Deleted items. They keep their row and their photos for 30 days, unless they are deleted permanently.
 */
class Trash
{
    public const int DAYS = 30;

    /** Said in the question before something is deleted. */
    public const string NOTICE = 'It moves to Recently deleted, where you can restore it for '.self::DAYS.' days.';

    /**
     * Everything that can be restored, by the name of its list.
     *
     * @var array<string, array{model: class-string<Model>, label: string, icon: string}>
     */
    public const array TYPES = [
        'announcements' => ['model' => Announcement::class, 'label' => 'Announcement', 'icon' => 'megaphone'],
        'events' => ['model' => Event::class, 'label' => 'Event', 'icon' => 'camera'],
        'important-dates' => ['model' => ImportantDate::class, 'label' => 'Important date', 'icon' => 'calendar'],
        'degree-faculties' => ['model' => DegreeFaculty::class, 'label' => 'Degree faculty', 'icon' => 'graduation'],
        'degree-levels' => ['model' => DegreeLevel::class, 'label' => 'Degree level', 'icon' => 'graduation'],
        'courses' => ['model' => Course::class, 'label' => 'Course', 'icon' => 'book'],
        'achievers' => ['model' => Achiever::class, 'label' => 'Medalist or position', 'icon' => 'award'],
        'success-stories' => ['model' => SuccessStory::class, 'label' => 'Graduate story', 'icon' => 'quote'],
        'faculty' => ['model' => FacultyMember::class, 'label' => 'Faculty or staff', 'icon' => 'users'],
        'sliders' => ['model' => Slider::class, 'label' => 'Slide', 'icon' => 'image'],
        'inquiries' => ['model' => ContactInquiry::class, 'label' => 'Inquiry', 'icon' => 'inbox'],
    ];

    /**
     * What a user may see here, which is what they may delete.
     *
     * @return array<string, array{model: class-string<Model>, label: string, icon: string}>
     */
    public static function typesFor(User $user): array
    {
        return array_filter(self::TYPES, fn (string $type): bool => $user->hasRole($type === 'inquiries' ? 'inquiry_officer' : 'content_manager'), ARRAY_FILTER_USE_KEY);
    }

    /**
     * Either every item is deleted or none is. The files go last, because they cannot be brought back.
     */
    public static function delete(bool $permanently, Model ...$items): void
    {
        $photos = $permanently ? array_merge(...array_map(self::photos(...), array_values($items))) : [];

        DB::transaction(function () use ($items, $permanently): void {
            foreach ($items as $item) {
                $permanently ? $item->forceDelete() : $item->delete();
            }
        });

        array_map(PhotoStorage::delete(...), $photos);
    }

    /**
     * Delete one item, add it to the activity log and say what happened.
     */
    public static function deleteOne(bool $permanently, Model $item): string
    {
        self::delete($permanently, $item);

        $label = lcfirst(self::TYPES[self::typeOf($item)]['label']);
        $name = $item instanceof ContactInquiry ? "#{$item->id}" : self::name($item);
        ActivityLogger::log('deleted_'.str(class_basename($item))->snake()->toString(), null, ($permanently ? 'Permanently deleted ' : 'Deleted ')."{$label}: {$name}");

        return '“'.self::name($item).'” '.($permanently ? 'deleted permanently.' : 'moved to Recently deleted.');
    }

    /**
     * Bring an item back to its place in the list. It stays hidden, so that it can be checked first.
     */
    public static function restore(Model $item): void
    {
        if ($item->isFillable('is_active')) {
            $item->is_active = false;
        }
        $item->restore();

        if ($item instanceof ImportantDate) {
            ImportantDate::putInOrder();
        } elseif ($item->isFillable('sort_order')) {
            ListOrder::place($item, (int) $item->sort_order, $item instanceof Achiever ? Achiever::where('type', $item->type) : null);
        }
    }

    /**
     * Deleted items of the given types, the latest first.
     *
     * @param  list<string>  $types
     * @return Collection<int, array{type: string, id: int, name: string, deleted_at: Carbon, days: int}>
     */
    public static function items(array $types): Collection
    {
        return collect($types)->flatMap(fn (string $type) => self::TYPES[$type]['model']::onlyTrashed()->where('deleted_at', '>', self::limit())->get()
            ->map(fn (Model $item): array => [
                'type' => $type,
                'id' => $item->id,
                'name' => self::name($item),
                'deleted_at' => $item->deleted_at,
                'days' => max(1, (int) ceil(now()->diffInDays($item->deleted_at->copy()->addDays(self::DAYS)))),
            ]))->sortByDesc('deleted_at')->values();
    }

    /**
     * Remove what was deleted more than 30 days ago. The server has no scheduled tasks, so this runs when
     * someone opens the panel, at most every six hours. A problem here must not keep them out.
     */
    public static function removeExpired(): void
    {
        rescue(function (): void {
            if (! Cache::add('trash-emptied', true, now()->addHours(6))) {
                return;
            }

            $expired = collect(self::TYPES)->flatMap(fn (array $type) => $type['model']::onlyTrashed()->where('deleted_at', '<=', self::limit())->get());

            if ($expired->isNotEmpty()) {
                self::delete(true, ...$expired->values()->all());
                ActivityLog::create(['action' => 'deleted_expired', 'description' => 'Removed '.$expired->count().' '.str('item')->plural($expired->count()).' deleted more than '.self::DAYS.' days ago', 'created_at' => now()]);
            }
        });
    }

    public static function name(Model $item): string
    {
        return (string) ($item->title ?? $item->name);
    }

    private static function limit(): Carbon
    {
        return now()->subDays(self::DAYS);
    }

    private static function typeOf(Model $item): string
    {
        return collect(self::TYPES)->search(fn (array $type): bool => $type['model'] === $item::class);
    }

    /**
     * @return list<string|null>
     */
    private static function photos(Model $item): array
    {
        return match (true) {
            $item instanceof Event => [...$item->photos()->pluck('image_path'), $item->thumbnail_path],
            $item instanceof SuccessStory => [$item->image_path, $item->photo_path],
            $item instanceof DegreeFaculty => [$item->photo_path, $item->poster_path],
            $item instanceof Announcement, $item instanceof Course, $item instanceof Achiever, $item instanceof Slider => [$item->image_path],
            default => [],
        };
    }
}
