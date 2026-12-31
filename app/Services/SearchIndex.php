<?php

namespace App\Services;

use App\Models\Achiever;
use App\Models\Course;
use App\Models\DegreeLevel;
use App\Models\Event;
use App\Models\FacultyMember;
use App\Models\SuccessStory;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Everything visitors can find with the search, kept in the cache until an admin changes something.
 */
class SearchIndex
{
    private const string CACHE_KEY = 'search-index.3';

    /** How much a match counts, by where the word was found. */
    private const float TITLE = 1.0;

    private const float DETAIL = 0.6;

    private const float KEYWORDS = 0.7;

    private const float BODY = 0.3;

    /** Other names people use for a degree program. */
    private const array PROGRAM_NAMES = ['Business Administration' => 'bba', 'Commerce' => 'bcom', 'Computer Science' => 'computing'];

    public function __construct(private PortalLayout $layout) {}

    /**
     * Entries with the weight of each of their words, and all words with their highest weight.
     *
     * @return array{entries: list<array{group: string, title: string, detail: ?string, url: string, words: array<string, float>}>, words: array<string, float>}
     */
    public function get(): array
    {
        // Text that is not saved yet must not reach other visitors.
        return PagePreview::isOn() ? $this->build() : Cache::remember(self::CACHE_KEY, now()->addHour(), $this->build(...));
    }

    /**
     * @return array{entries: list<array{group: string, title: string, detail: ?string, url: string, words: array<string, float>}>, words: array<string, float>}
     */
    private function build(): array
    {
        return self::of([...$this->degrees(), ...$this->courses(), ...$this->shortCourses(), ...$this->pages(), ...$this->people(), ...$this->events()]);
    }

    /**
     * An index of the given entries.
     *
     * @template TEntry of array{words: array<string, float>}
     *
     * @param  list<TEntry>  $entries
     * @return array{entries: list<TEntry>, words: array<string, float>}
     */
    public static function of(array $entries): array
    {
        $words = [];

        foreach ($entries as $entry) {
            foreach ($entry['words'] as $word => $weight) {
                $words[$word] = max($weight, $words[$word] ?? 0);
            }
        }

        return ['entries' => $entries, 'words' => $words];
    }

    public static function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @return array{group: string, title: string, detail: ?string, url: string, words: array<string, float>}
     */
    public static function entry(string $group, string $title, ?string $detail, string $url, string $keywords = '', string $body = ''): array
    {
        $words = [];
        $titleWords = SearchWords::of($title);
        $joined = array_map(fn (string $first, string $second): string => $first.$second, array_slice($titleWords, 0, -1), array_slice($titleWords, 1));

        foreach ([[self::BODY, SearchWords::of($body)], [self::DETAIL, SearchWords::of((string) $detail)], [self::KEYWORDS, [...SearchWords::of($keywords), ...$joined]], [self::TITLE, $titleWords]] as [$weight, $found]) {
            foreach ($found as $word) {
                $words[$word] = max($weight, $words[$word] ?? 0);
            }
        }

        return ['group' => $group, 'title' => $title, 'detail' => $detail, 'url' => $url, 'words' => $words];
    }

    /**
     * Other names of a degree program, such as "cs" and "bscs" for Computer Science.
     */
    public static function programKeywords(string $program, string $degree): string
    {
        $words = SearchWords::of(Str::before($program, '('));
        $initials = count($words) > 1 ? implode('', array_map(fn (string $word): string => $word[0], $words)) : '';

        return implode(' ', [$initials, $initials !== '' ? $degree.$initials : '', self::PROGRAM_NAMES[$program] ?? '', 'degree program']);
    }

    /**
     * Degree programs, which are also found by their short names, such as "CS" and "BSCS".
     *
     * @return list<array{group: string, title: string, detail: ?string, url: string, words: array<string, float>}>
     */
    private function degrees(): array
    {
        return DegreeLevel::active()->get()->toBase()->flatMap(function (DegreeLevel $level): array {
            $url = route('admissions', [], false).'#level-'.$level->id;
            $degree = SearchWords::of($level->name)[0] ?? '';

            return array_map(function (array $link) use ($level, $degree, $url): array {
                $program = $link['name'];

                return self::entry('degrees', $program, $level->name, $url, self::programKeywords($program, $degree));
            }, $level->programLinks());
        })->values()->all();
    }

    /**
     * @return list<array{group: string, title: string, detail: ?string, url: string, words: array<string, float>}>
     */
    private function courses(): array
    {
        return Course::active()->with('modules')->get()->toBase()->map(fn (Course $course): array => self::entry(
            'courses', $course->title, $course->duration, route('programs.show', $course->slug, false), 'course',
            $course->overview.' '.$course->modules->map(fn ($module): string => $module->title.' '.implode(' ', $module->topics ?? []))->implode(' '),
        ))->all();
    }

    /**
     * @return list<array{group: string, title: string, detail: ?string, url: string, words: array<string, float>}>
     */
    private function shortCourses(): array
    {
        return collect((new PageContent('admissions'))->pairs('short_courses'))
            ->map(fn (string $duration, string $course): array => self::entry('short', $course, $duration, route('admissions', [], false).'#short-courses', 'short course'))
            ->values()->all();
    }

    /**
     * Achievers, graduates and staff.
     *
     * @return list<array{group: string, title: string, detail: ?string, url: string, words: array<string, float>}>
     */
    private function people(): array
    {
        return [
            ...Achiever::active()->get()->toBase()->map(fn (Achiever $achiever): array => self::entry(
                'achievers', $achiever->name, $achiever->degree, route($achiever->type === 'gold_medalist' ? 'campus.gold-medalists' : 'campus.position-holders', [], false), '', (string) $achiever->convocation_group,
            )),
            ...SuccessStory::active()->get()->toBase()->map(fn (SuccessStory $story): array => self::entry(
                'stories', $story->name, $story->subtitle, $story->link() ?? route('home', [], false).'#stories', '', (string) $story->content,
            )),
            ...FacultyMember::active()->get()->toBase()->map(fn (FacultyMember $member): array => self::entry(
                'faculty', $member->name, $member->designation, route('campus.faculty', [], false), (string) $member->department,
            )),
        ];
    }

    /**
     * @return list<array{group: string, title: string, detail: ?string, url: string, words: array<string, float>}>
     */
    private function events(): array
    {
        return Event::active()->get()->toBase()->map(fn (Event $event): array => self::entry(
            'events', $event->title, $event->subtitle, route('campus.event', $event->slug, false), 'event', (string) $event->description,
        ))->all();
    }

    /**
     * Information pages, with other words visitors may look for them by.
     *
     * @return list<array{group: string, title: string, detail: ?string, url: string, words: array<string, float>}>
     */
    private function pages(): array
    {
        $labels = $this->layout->labels();
        $settings = $this->layout->settings();

        return array_map(fn (array $page): array => self::entry('pages', $page[0], null, $page[1], $page[2]), [
            [$labels->text('footer_admission'), route('admissions', [], false), 'admissions apply application form online requirements documents checklist credit transfer eligibility merit criteria scholarships fee structure installments dates last date deadline register enroll programs courses virtual university vu cci sialkot'],
            [$labels->text('menu_contact'), route('contact', [], false), 'phone telephone mobile cell number call helpline email whatsapp address map location inquiry timing office virtual university vu cci sialkot'],
            ...array_map(fn (array $campus): array => [$this->layout->tourName($campus['name']), route('campus.tour', $campus['slug'], false), "campus video map address location visit {$campus['name']} {$campus['code']}"], $this->layout->contact()['campuses']),
            [$labels->text('menu_facilities'), route('campus.facilities', [], false), 'campus labs library lecture halls classrooms computers internet cafeteria sports generator'],
            [$labels->text('menu_faculty'), route('campus.faculty', [], false), 'teachers instructors professors staff'],
            [$labels->text('menu_gallery'), route('campus.gallery', [], false), 'photos pictures images events'],
            [$labels->text('menu_medalists'), route('campus.gold-medalists', [], false), 'achievements convocation toppers students'],
            [$labels->text('menu_positions'), route('campus.position-holders', [], false), 'achievements convocation toppers students'],
            [$labels->text('menu_welcome'), route('about.page', 'welcome', false), 'orientation new students virtual university vu cci sialkot'],
            [$labels->text('menu_ceo'), route('about.page', 'ceo-message', false), 'Sohail Amir Khan director head principal'],
            [$labels->text('menu_affiliations'), route('about.page', 'affiliations', false), 'accreditation accredited recognized HEC virtual university vu cci Pakistan Computer Bureau Skill Development Council UN Information Center'],
            [$labels->text('menu_policy'), route('about.page', 'harassment-policy', false), 'protection against sexual harassment women workplace complaint focal person'],
            [$settings->text('login_label'), $settings->text('login_url'), 'vulms lms login portal sign in student'],
            ...collect((new PageContent('home'))->pairs('student_links'))->reject(fn (string $url): bool => $url === $settings->text('login_url'))->map(fn (string $url, string $name): array => [$name, $url, 'student link'])->values(),
        ]);
    }
}
