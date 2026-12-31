<?php

namespace App\Models;

use Database\Factories\AnnouncementFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Announcement extends Model
{
    /** @use HasFactory<AnnouncementFactory> */
    use HasFactory, SoftDeletes;

    /**
     * Where the button can lead, with the route of each page. "other" uses link_url.
     *
     * @var array<string, array{label: string, route: ?string}>
     */
    public const array LINK_PAGES = [
        'admissions' => ['label' => 'Admission information page', 'route' => 'admissions'],
        'contact' => ['label' => 'Contact page', 'route' => 'contact'],
        'gallery' => ['label' => 'Events and gallery page', 'route' => 'campus.gallery'],
        'other' => ['label' => 'Another web address', 'route' => null],
    ];

    /**
     * What an announcement can be about, with its label, icon and colour on the website.
     *
     * @var array<string, array{label: string, icon: string, accent: string, example: string}>
     */
    public const array KINDS = [
        'general' => ['label' => 'Announcement', 'icon' => 'megaphone', 'accent' => '#c5a25d', 'example' => 'Any other news'],
        'admissions' => ['label' => 'Admissions', 'icon' => 'graduation', 'accent' => '#c5a25d', 'example' => 'Admissions open, last date'],
        'event' => ['label' => 'Event', 'icon' => 'calendar', 'accent' => '#86bdf5', 'example' => 'Convocation, sports gala, seminar'],
        'exams' => ['label' => 'Exams and results', 'icon' => 'file', 'accent' => '#b9a8f2', 'example' => 'Date sheet, results are out'],
        'holiday' => ['label' => 'Holiday', 'icon' => 'home', 'accent' => '#86d0a8', 'example' => 'Eid, campus closed'],
        'achievement' => ['label' => 'Congratulations', 'icon' => 'award', 'accent' => '#e6c667', 'example' => 'Medals, positions, awards'],
        'urgent' => ['label' => 'Important notice', 'icon' => 'alert', 'accent' => '#ff9d8a', 'example' => 'Changed timings, urgent news'],
    ];

    protected $fillable = ['kind', 'title', 'body', 'when_text', 'where_text', 'image_path', 'image_style', 'image_focus', 'starts_on', 'ends_on', 'in_popup', 'in_bar', 'show_campuses', 'button_label', 'link_page', 'link_url', 'sort_order', 'is_active'];

    protected $attributes = ['kind' => 'general', 'image_style' => 'photo', 'image_focus' => 50];

    protected $casts = ['starts_on' => 'date', 'ends_on' => 'date', 'in_popup' => 'boolean', 'in_bar' => 'boolean', 'show_campuses' => 'boolean', 'is_active' => 'boolean'];

    /**
     * Announcements that visitors see today, in list order.
     */
    public function scopeLive($query)
    {
        $today = Carbon::today('Asia/Karachi')->toDateString();

        return $query->where('is_active', true)->whereDate('starts_on', '<=', $today)->whereDate('ends_on', '>=', $today)->orderBy('sort_order');
    }

    /**
     * The one popup of today: the first announcement in the list, or else the next event that is announced.
     *
     * @param  string  $eventButton  Text of the button that opens an event
     */
    public static function popup(string $eventButton): ?self
    {
        return static::live()->where('in_popup', true)->first()
            ?? Event::active()->current()->where('is_announced', true)->first()?->announcement($eventButton);
    }

    public static function bar(): ?self
    {
        return static::live()->where('in_bar', true)->first();
    }

    /**
     * @return array{label: string, icon: string, accent: string, example: string}
     */
    public function look(): array
    {
        return self::KINDS[$this->kind] ?? self::KINDS['general'];
    }

    /**
     * A finished poster already has its text, so it is shown alone.
     */
    public function isPoster(): bool
    {
        return $this->image_path !== null && $this->image_style === 'poster';
    }

    /**
     * Width divided by height.
     */
    public function imageRatio(): float
    {
        $size = @getimagesize(public_path((string) $this->image_path));

        return $size && $size[1] > 0 ? round($size[0] / $size[1], 4) : 0.8;
    }

    public function linkUrl(): ?string
    {
        $route = self::LINK_PAGES[$this->link_page]['route'] ?? null;

        return $route ? route($route) : $this->link_url;
    }

    /**
     * @return 'hidden'|'scheduled'|'live'|'ended'
     */
    public function state(): string
    {
        $today = Carbon::today('Asia/Karachi')->toDateString();

        return match (true) {
            ! $this->is_active => 'hidden',
            $this->ends_on->toDateString() < $today => 'ended',
            $this->starts_on->toDateString() > $today => 'scheduled',
            default => 'live',
        };
    }

    /**
     * The state in words, for the admin panel.
     */
    public function stateLabel(): string
    {
        return match ($this->state()) {
            'hidden' => 'Hidden',
            'ended' => 'Ended '.$this->ends_on->format('j M Y'),
            'scheduled' => 'Starts '.$this->starts_on->format('j M Y'),
            'live' => 'Live until '.$this->ends_on->format('j M Y'),
        };
    }
}
