<?php

namespace App\Services;

use App\Models\Achiever;
use App\Models\Announcement;
use App\Models\ContactInquiry;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\DegreeFaculty;
use App\Models\DegreeLevel;
use App\Models\Event;
use App\Models\FacultyMember;
use App\Models\ImportantDate;
use App\Models\Slider;
use App\Models\SuccessStory;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Finds screens of the admin panel and everything that can be edited there, in the same forgiving way as the
 * search of the website. Admin users are left out, because their list asks for the password first.
 */
class AdminSearch
{
    private const int PER_GROUP = 20;

    private const int CLOSEST = 8;

    /** Newest inquiries that are also found when the search is misspelled. Older ones need the exact letters. */
    private const int RECENT_INQUIRIES = 300;

    /** Types of boxes on the page editors that hold no text to search. */
    private const array WITHOUT_TEXT = ['photo', 'position', 'pdf', 'map', 'video', 'number'];

    public function __construct(private SiteSearch $search) {}

    /**
     * Results in groups, both from the best to the weakest match. "isClose" is true when nothing really matches
     * and these are only the most similar names.
     *
     * @return array{groups: array<string, list<array{group: string, title: string, detail: ?string, url: string, icon: string, isHidden: bool, marks: array<string, int>}>>, corrected: ?string, isClose: bool}
     */
    public function find(string $query, User $user): array
    {
        if (SearchWords::of($query) === []) {
            return ['groups' => [], 'corrected' => null, 'isClose' => false];
        }

        $entries = [
            ...$this->screens($user),
            ...($user->hasRole('content_manager') ? [...$this->sections($user), ...$this->records()] : []),
            ...($user->hasRole('inquiry_officer') ? $this->inquiries($query) : []),
        ];
        ['results' => $results, 'corrected' => $corrected] = $this->search->search($query, fn (): array => SearchIndex::of($entries));
        $isClose = $results === [];

        return [
            'groups' => collect($isClose ? $this->closest($query, $entries) : $results)->groupBy('group')
                ->map(fn ($items): array => $items->take(self::PER_GROUP)->all())->all(),
            'corrected' => $corrected,
            'isClose' => $isClose,
        ];
    }

    /**
     * Links of the sidebar, and the forms that add something.
     *
     * @return list<array<string, mixed>>
     */
    private function screens(User $user): array
    {
        $screens = [];

        foreach (AdminMenu::sidebar($user) as ['links' => $links]) {
            foreach ($links as $link) {
                $screens[] = $this->entry('Screens', $link['icon'], $link['label'], null, $link['url'], ['admin.activity-logs.index' => 'history changes sign-ins', 'admin.trash.index' => 'trash bin restore undo removed'][$link['route']] ?? '');
            }
        }

        $screens[] = $this->entry('Screens', 'shield', 'Your profile', null, route('admin.profile.edit'), 'account password photo name email devices');

        if (! $user->hasRole('content_manager')) {
            return $screens;
        }

        $screens[] = $this->entry('Screens', 'image', 'Slides', 'Homepage', route('admin.sliders.index'), 'slider slideshow banner photos');

        foreach ([
            'Add announcement' => ['announcements'], 'Add event' => ['events'], 'Add important date' => ['important-dates'], 'Add slide' => ['sliders'],
            'Add course' => ['courses'], 'Add gold medalist' => ['achievers', ['type' => 'gold_medalist']], 'Add position holder' => ['achievers', ['type' => 'position_holder']],
            'Add graduate story' => ['success-stories'], 'Add faculty or staff' => ['faculty'], 'Add degree faculty' => ['degree-faculties'], 'Add degree level' => ['degree-levels'],
        ] as $label => $form) {
            $screens[] = $this->entry('Screens', 'plus', $label, null, route("admin.{$form[0]}.create", $form[1] ?? []), 'new create upload');
        }

        return $screens;
    }

    /**
     * Sections of the page editors, also found by the names of their boxes and the text now in them.
     *
     * @return list<array<string, mixed>>
     */
    private function sections(User $user): array
    {
        $contents = [];
        $sections = [];

        foreach (AdminMenu::EDITORS as $editor => ['title' => $title, 'icon' => $icon]) {
            foreach (AdminMenu::sections($editor, $user) as ['title' => $name, 'page' => $page, 'section' => $section, 'url' => $url]) {
                $content = $contents[$page] ??= new PageContent($page);
                $keywords = [];
                $body = [];

                foreach (config("pages.{$page}.sections.{$section}.fields") as $key => $field) {
                    $keywords[] = $field['label'];

                    if ($field['type'] === 'textarea') {
                        $body[] = $content->text($key);
                    } elseif (! in_array($field['type'], self::WITHOUT_TEXT, true)) {
                        $keywords[] = $content->text($key);
                    }
                }

                $sections[] = $this->entry('Text and photos on pages', $icon, $name, $title, $url, implode(' ', $keywords), implode(' ', $body));
            }
        }

        return $sections;
    }

    /**
     * Everything kept in a list.
     *
     * @return list<array<string, mixed>>
     */
    private function records(): array
    {
        $courses = $this->all(Course::class)->load('modules');
        $levels = $this->all(DegreeLevel::class);

        return [
            ...$this->list('Homepage slides', 'image', 'sliders', $this->all(Slider::class), fn (Slider $slide): array => [$slide->title, null, 'slide slider homepage', $slide->alt_text]),
            ...$this->list('Events', 'camera', 'events', $this->all(Event::class), fn (Event $event): array => [$event->title, $event->subtitle, 'event '.$event->starts_on?->format('j F Y'), $event->description]),
            ...$this->list('Medalists and positions', 'award', 'achievers', $this->all(Achiever::class), fn (Achiever $achiever): array => [$achiever->name, $achiever->degree, $achiever->convocation_group.' '.Achiever::TYPES[$achiever->type].' '.$achiever->cgpa]),
            ...$this->list('Graduate stories', 'quote', 'success-stories', $this->all(SuccessStory::class), fn (SuccessStory $story): array => [$story->name, $story->subtitle, 'graduate success story', $story->content]),
            ...$this->list('Faculty and staff', 'users', 'faculty', $this->all(FacultyMember::class), fn (FacultyMember $member): array => [$member->name, $member->designation, "faculty staff teacher {$member->department} {$member->qualification} {$member->campus} {$member->email}"]),
            ...$this->list('Courses', 'book', 'courses', $courses, fn (Course $course): array => [$course->title, $course->duration, 'course', $course->overview]),
            ...$courses->flatMap(fn (Course $course): array => $course->modules->map(fn (CourseModule $module): array => $this->entry(
                'Course outlines', 'book', $module->title, $course->title, route('admin.courses.edit', $course).'#outline', 'outline module', implode(' ', $module->topics ?? []), ! $course->is_active,
            ))->all()),
            ...$this->list('Announcements', 'megaphone', 'announcements', $this->all(Announcement::class), fn (Announcement $announcement): array => [$announcement->title, $announcement->when_text, 'announcement popup '.$announcement->where_text, $announcement->body]),
            ...$this->list('Important dates', 'calendar', 'important-dates', $this->all(ImportantDate::class), fn (ImportantDate $date): array => [$date->title, $date->date_label, 'important date '.$date->calendarDate()?->format('j F Y')]),
            ...$this->list('Degree programs', 'graduation', 'degree-faculties', $this->all(DegreeFaculty::class), fn (DegreeFaculty $faculty): array => [$faculty->name, 'Faculty', 'degree '.implode(' ', $faculty->subjects ?? [])]),
            ...$this->list('Degree programs', 'graduation', 'degree-levels', $levels, fn (DegreeLevel $level): array => [$level->name, 'Degree level', 'program']),
            ...$levels->flatMap(fn (DegreeLevel $level): array => array_map(fn (array $program): array => $this->entry(
                'Degree programs', 'graduation', $program['name'], $level->name, route('admin.degree-levels.edit', $level), SearchIndex::programKeywords($program['name'], SearchWords::of($level->name)[0] ?? ''), '', ! $level->is_active,
            ), $level->programLinks())),
        ];
    }

    /**
     * The newest inquiries, and older ones with every word of the search.
     *
     * @return list<array<string, mixed>>
     */
    private function inquiries(string $query): array
    {
        $older = ContactInquiry::query();

        foreach (preg_split('/\s+/u', trim($query), 8) as $word) {
            $older->where(function (Builder $builder) use ($word): void {
                foreach (['name', 'email', 'phone', 'inquiry'] as $column) {
                    $builder->orWhereRaw("{$column} like ? escape '!'", ['%'.AdminList::escape($word).'%']);
                }
            });
        }

        return ContactInquiry::latest()->latest('id')->limit(self::RECENT_INQUIRIES)->get()
            ->concat($older->latest()->latest('id')->limit(self::PER_GROUP)->get())->unique('id')->toBase()
            ->map(fn (ContactInquiry $inquiry): array => $this->entry(
                'Inquiries', 'inbox', $inquiry->name, $inquiry->inquiry, route('admin.inquiries.show', $inquiry),
                "inquiry message {$inquiry->email} {$inquiry->phone} ".preg_replace('/\D/', '', (string) $inquiry->phone),
            ))->values()->all();
    }

    /**
     * The entries whose names look most like the search, for when nothing matches.
     *
     * @param  list<array<string, mixed>>  $entries
     * @return list<array<string, mixed>>
     */
    private function closest(string $query, array $entries): array
    {
        $typed = SearchWords::of($query);

        return collect($entries)
            ->map(function (array $entry) use ($typed): array {
                $title = SearchWords::of($entry['title']);
                $scores = array_map(fn (string $word): float => max([0.0, ...array_map(function (string $other) use ($word): float {
                    similar_text($word, $other, $percent);

                    return $percent;
                }, $title)]), $typed);

                return [...array_diff_key($entry, ['words' => true]), 'marks' => [], 'score' => array_sum($scores) / count($scores)];
            })
            ->filter(fn (array $entry): bool => $entry['score'] >= 45)
            ->sortByDesc('score')->take(self::CLOSEST)->values()->all();
    }

    /**
     * @template TModel of Model
     *
     * @param  class-string<TModel>  $model
     * @return Collection<int, TModel>
     */
    private function all(string $model): Collection
    {
        return $model::query()->orderBy('sort_order')->orderBy('id')->get();
    }

    /**
     * @param  Collection<int, Model>  $records
     * @param  callable(Model): array{0: string, 1: ?string, 2: string, 3?: ?string}  $text  Name, line under it, keywords and long text
     * @return list<array<string, mixed>>
     */
    private function list(string $group, string $icon, string $name, Collection $records, callable $text): array
    {
        return $records->toBase()->map(function (Model $record) use ($group, $icon, $name, $text): array {
            [$title, $detail, $keywords, $body] = [...$text($record), null];

            return $this->entry($group, $icon, $title, $detail, route("admin.{$name}.edit", $record), $keywords, (string) $body, ! $record->is_active);
        })->values()->all();
    }

    /**
     * @return array{group: string, title: string, detail: ?string, url: string, words: array<string, float>, icon: string, isHidden: bool}
     */
    private function entry(string $group, string $icon, string $title, ?string $detail, string $url, string $keywords = '', string $body = '', bool $isHidden = false): array
    {
        $entry = SearchIndex::entry($group, $title, $detail, $url, $keywords, $body);

        return [...$entry, 'detail' => filled($detail) ? Str::limit(Str::squish($detail), 90) : null, 'icon' => $icon, 'isHidden' => $isHidden];
    }
}
