<?php

namespace App\Models;

use App\Services\TextRepair;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Event extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'subtitle', 'starts_on', 'ends_on', 'is_announced', 'slug', 'thumbnail_path', 'cover_path', 'cover_focus', 'description', 'legacy_path', 'sort_order', 'is_active'];

    protected $casts = ['starts_on' => 'date', 'ends_on' => 'date', 'is_announced' => 'boolean', 'is_active' => 'boolean'];

    public function photos()
    {
        return $this->hasMany(EventPhoto::class)->orderBy('sort_order');
    }

    /**
     * Events on the website: first those going on or still to come, by date, and then the rest in list order.
     */
    public function scopeActive($query)
    {
        $today = Carbon::today('Asia/Karachi')->toDateString();

        return $query->where('is_active', true)
            ->orderByRaw('case when coalesce(ends_on, starts_on) >= ? then 0 else 1 end', [$today])
            ->orderByRaw('case when coalesce(ends_on, starts_on) >= ? then starts_on end', [$today])
            ->orderBy('sort_order');
    }

    /**
     * Events that are going on or still to come.
     */
    public function scopeCurrent($query)
    {
        return $query->whereRaw('coalesce(ends_on, starts_on) >= ?', [Carbon::today('Asia/Karachi')->toDateString()]);
    }

    /**
     * @return 'upcoming'|'now'|null Null when the event is over or has no date
     */
    public function timing(): ?string
    {
        $today = Carbon::today('Asia/Karachi')->toDateString();

        return match (true) {
            $this->starts_on === null, ($this->ends_on ?? $this->starts_on)->toDateString() < $today => null,
            $this->starts_on->toDateString() > $today => 'upcoming',
            default => 'now',
        };
    }

    /**
     * For example "5 January 2027", or "5 January to 7 January 2027".
     */
    public function dateLabel(): string
    {
        if ($this->ends_on === null || $this->ends_on->equalTo($this->starts_on)) {
            return (string) $this->starts_on?->format('j F Y');
        }

        return $this->starts_on->format($this->starts_on->year === $this->ends_on->year ? 'j F' : 'j F Y').' to '.$this->ends_on->format('j F Y');
    }

    /**
     * The popup for this event.
     */
    public function announcement(string $button): Announcement
    {
        return new Announcement([
            'kind' => 'event',
            'title' => $this->subtitle ?: $this->title,
            'body' => $this->summary(),
            'when_text' => $this->dateLabel(),
            'image_path' => $this->coverPath(),
            'image_focus' => $this->cover_focus ?? 50,
            'button_label' => $button,
            'link_page' => 'other',
            'link_url' => route('campus.event', $this->slug),
        ]);
    }

    /**
     * The chosen cover photo, falling back to the first gallery photo and then the thumbnail.
     */
    public function coverPath(): ?string
    {
        return $this->cover_path ?? $this->photos->first()?->image_path ?? ($this->thumbnail_path ?: null);
    }

    /**
     * CSS position of the cover when it is cropped.
     */
    public function coverPosition(): string
    {
        return "object-position: {$this->cover_focus}% 50%";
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
