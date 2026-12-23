<?php

namespace App\Http\Controllers;

use App\Models\Achiever;
use App\Models\Course;
use App\Models\DegreeLevel;
use App\Models\Event;
use App\Models\FacultyMember;
use App\Models\ImportantDate;
use App\Models\SuccessStory;
use App\Services\PageContent;
use App\Services\PortalLayout;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    private const RESULTS_PER_GROUP = 100;

    public function index(Request $request): View
    {
        $input = $request->query('query');
        $query = is_string($input) ? Str::limit(trim($input), 100, '') : '';

        $groups = $query === '' ? [] : $this->search($query);

        return view('pages.search', [
            'query' => $query,
            'groups' => collect($groups)->filter(),
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }

    /**
     * Matching records by group. Each group has its heading among the labels, as "results_" and its key.
     *
     * @return array<string, list<array{title: string, detail: ?string, url: string}>>
     */
    private function search(string $query): array
    {
        $term = "%{$query}%";

        return [
            'degrees' => $this->matching($query, $this->degreePrograms()),
            'courses' => Course::active()
                ->whereAny(['title', 'overview'], 'like', $term)
                ->limit(self::RESULTS_PER_GROUP)
                ->get(['title', 'slug', 'duration'])
                ->map(fn (Course $course): array => [
                    'title' => $course->title,
                    'detail' => $course->duration,
                    'url' => route('programs.show', $course->slug, false),
                ])->all(),
            'short' => $this->matching($query, $this->shortCourses()),
            'pages' => $this->matching($query, $this->pages()),
            'achievers' => Achiever::active()
                ->whereAny(['name', 'degree'], 'like', $term)
                ->limit(self::RESULTS_PER_GROUP)
                ->get(['name', 'type', 'degree'])
                ->map(fn (Achiever $achiever): array => [
                    'title' => $achiever->name,
                    'detail' => $achiever->degree,
                    'url' => route($achiever->type === 'gold_medalist' ? 'campus.gold-medalists' : 'campus.position-holders', [], false),
                ])->all(),
            'stories' => SuccessStory::active()
                ->where('name', 'like', $term)
                ->limit(self::RESULTS_PER_GROUP)
                ->get(['name', 'slug', 'content', 'target_url'])
                ->map(fn (SuccessStory $story): array => [
                    'title' => $story->name,
                    'detail' => null,
                    'url' => $story->link() ?? route('home', [], false).'#stories',
                ])->all(),
            'faculty' => FacultyMember::active()
                ->whereAny(['name', 'designation', 'department'], 'like', $term)
                ->limit(self::RESULTS_PER_GROUP)
                ->get(['name', 'designation'])
                ->map(fn (FacultyMember $member): array => [
                    'title' => $member->name,
                    'detail' => $member->designation,
                    'url' => route('campus.faculty', [], false),
                ])->all(),
            'events' => Event::active()
                ->whereAny(['title', 'subtitle'], 'like', $term)
                ->limit(self::RESULTS_PER_GROUP)
                ->get(['title', 'subtitle', 'slug'])
                ->map(fn (Event $event): array => [
                    'title' => $event->title,
                    'detail' => $event->subtitle,
                    'url' => route('campus.event', $event->slug, false),
                ])->all(),
        ];
    }

    /**
     * Keep the entries in which every search word starts a word, so "IT" finds "IT Basics" but not "Finite".
     *
     * @param  list<array{title: string, detail: ?string, url: string, keywords?: string}>  $entries
     * @return list<array{title: string, detail: ?string, url: string}>
     */
    private function matching(string $query, array $entries): array
    {
        $words = array_diff(
            preg_split('/[^\p{L}\p{N}]+/u', $this->searchable($query), -1, PREG_SPLIT_NO_EMPTY) ?: [],
            ['in', 'of', 'and', 'the', 'for'],
        );

        if ($words === []) {
            return [];
        }

        return collect($entries)
            ->filter(function (array $entry) use ($words): bool {
                $text = $this->searchable(implode(' ', [$entry['title'], $entry['detail'], $entry['keywords'] ?? '']));

                return collect($words)->every(fn (string $word): bool => preg_match('/(?<![\p{L}\p{N}])'.$word.'/u', $text) === 1);
            })
            ->map(fn (array $entry): array => Arr::only($entry, ['title', 'detail', 'url']))
            ->values()
            ->all();
    }

    /**
     * Lower-case text without full stops, so "BEd" and "B.Ed." are the same word.
     */
    private function searchable(string $text): string
    {
        return str_replace('.', '', mb_strtolower($text));
    }

    /**
     * @return list<array{title: string, detail: string, url: string}>
     */
    private function degreePrograms(): array
    {
        return DegreeLevel::active()->get()->toBase()->flatMap(fn (DegreeLevel $level): array => array_map(fn (string $program): array => [
            'title' => $program,
            'detail' => $level->name,
            'url' => route('admissions', [], false).'#programs',
        ], $level->programs))->all();
    }

    /**
     * @return list<array{title: string, detail: string, url: string}>
     */
    private function shortCourses(): array
    {
        return collect((new PageContent('admissions'))->pairs('short_courses'))->map(fn (string $duration, string $course): array => [
            'title' => $course,
            'detail' => $duration,
            'url' => route('admissions', [], false).'#short-courses',
        ])->values()->all();
    }

    /**
     * Information pages, with other words visitors may look for them by.
     *
     * @return list<array{title: string, detail: null, url: string, keywords: string}>
     */
    private function pages(): array
    {
        $layout = app(PortalLayout::class);
        $labels = $layout->labels();

        return array_map(fn (array $page): array => [
            'title' => $page[0],
            'detail' => null,
            'url' => $page[1],
            'keywords' => $page[2],
        ], [
            [$labels->text('footer_admission'), route('admissions', [], false), 'admissions apply requirements documents checklist credit transfer eligibility scholarships fee installments dates'],
            [$labels->text('menu_contact'), route('contact', [], false), 'phone email whatsapp address map location inquiry'],
            ...array_map(fn (array $campus): array => [$layout->tourName($campus['name']), route('campus.tour', $campus['slug'], false), "campus video map address {$campus['code']}"], $layout->contact()['campuses']),
            [$labels->text('menu_facilities'), route('campus.facilities', [], false), 'campus labs library lecture halls classrooms computers'],
            [$labels->text('menu_faculty'), route('campus.faculty', [], false), 'teachers instructors'],
            [$labels->text('menu_gallery'), route('campus.gallery', [], false), 'photos pictures'],
            [$labels->text('menu_medalists'), route('campus.gold-medalists', [], false), 'achievements convocation'],
            [$labels->text('menu_positions'), route('campus.position-holders', [], false), 'achievements convocation'],
            [$labels->text('menu_welcome'), route('about.page', 'welcome', false), 'orientation new students'],
            [$labels->text('menu_ceo'), route('about.page', 'ceo-message', false), 'Sohail Amir Khan'],
            [$labels->text('menu_affiliations'), route('about.page', 'affiliations', false), 'accreditation accredited Pakistan Computer Bureau Skill Development Council UN Information Center'],
            [$labels->text('menu_policy'), route('about.page', 'harassment-policy', false), 'protection against sexual harassment women workplace complaint focal person'],
        ]);
    }
}
