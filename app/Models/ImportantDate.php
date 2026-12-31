<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class ImportantDate extends Model
{
    use SoftDeletes;

    protected $fillable = ['date_label', 'title', 'url', 'is_external', 'sort_order', 'is_active'];

    protected $casts = ['is_external' => 'boolean', 'is_active' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    /**
     * The calendar date held in date_label (e.g. "06-JUL-2026"), or null when it is not a date.
     */
    public function calendarDate(): ?Carbon
    {
        $label = trim((string) $this->date_label);

        if (preg_match('/^\d{1,2}-[A-Z]{3}-\d{4}$/i', $label) !== 1) {
            return null;
        }

        return rescue(fn (): Carbon => Carbon::createFromFormat('!j-M-Y', $label, 'Asia/Karachi'), null, false);
    }

    public function hasPassed(): bool
    {
        return $this->calendarDate()?->lt(Carbon::today('Asia/Karachi')) ?? false;
    }

    /**
     * How far away the date is, such as "In 12 days", or null when there is no date.
     */
    public function countdown(): ?string
    {
        $date = $this->calendarDate();

        if ($date === null) {
            return null;
        }

        $days = (int) round(Carbon::today('Asia/Karachi')->diffInDays($date));

        return match (true) {
            $days === 0 => 'Today',
            $days === 1 => 'Tomorrow',
            $days === -1 => 'Yesterday',
            $days > 0 => "In {$days} days",
            default => abs($days).' days ago',
        };
    }

    /**
     * Renumber the records so links keep their order and dated items follow by date.
     */
    public static function putInOrder(): void
    {
        static::orderBy('sort_order')->orderBy('id')->get()
            ->sortBy(fn (self $item): int => $item->calendarDate()?->getTimestamp() ?? 0)
            ->values()
            ->each(fn (self $item, int $index) => $item->update(['sort_order' => $index + 1]));
    }

    public static function nextUpcoming(): ?self
    {
        $today = Carbon::today('Asia/Karachi');

        return static::active()->get()
            ->filter(fn (self $item): bool => $item->calendarDate()?->gte($today) ?? false)
            ->sortBy(fn (self $item): int => $item->calendarDate()->getTimestamp())
            ->first();
    }
}
