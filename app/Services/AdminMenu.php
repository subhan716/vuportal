<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;

/**
 * Groups everything in the admin panel by what a person wants to change, whatever page of config/pages.php it is kept in.
 */
class AdminMenu
{
    /**
     * Each editor is one link in the sidebar, with its sections as tabs. A section is written "page.section",
     * and a page alone stands for all of its sections.
     *
     * @var array<string, array{title: string, icon: string, sections: list<string>}>
     */
    public const array EDITORS = [
        'home' => ['title' => 'Homepage', 'icon' => 'home', 'sections' => ['home', 'settings.numbers']],
        'admissions' => ['title' => 'Admissions', 'icon' => 'file', 'sections' => ['admissions']],
        'about' => ['title' => 'About us', 'icon' => 'info', 'sections' => ['about']],
        'facilities' => ['title' => 'Facilities', 'icon' => 'building', 'sections' => ['facilities']],
        'contact' => ['title' => 'Contact and campuses', 'icon' => 'phone', 'sections' => ['settings.railway', 'settings.shahabpura', 'settings.contact', 'other.contact', 'other.tours']],
        'headings' => ['title' => 'Other page headings', 'icon' => 'pages', 'sections' => ['other.events', 'other.medalists', 'other.positions', 'other.faculty', 'other.details', 'other.labels']],
        'frame' => ['title' => 'Logo, menu and footer', 'icon' => 'image', 'sections' => ['settings.frame', 'other.menus', 'settings.social', 'other.notices']],
        'search' => ['title' => 'Search and Google', 'icon' => 'search', 'sections' => ['other.search', 'other.results', 'settings.google']],
    ];

    /**
     * The groups of sidebar links that a user may open.
     *
     * @return list<array{heading: ?string, links: list<array{label: string, icon: string, url: string, active: bool, route: string}>}>
     */
    public static function sidebar(User $user): array
    {
        $isManager = $user->hasRole('content_manager');
        $isOfficer = $user->hasRole('inquiry_officer');
        $isSuperAdmin = $user->role === 'super_admin';

        return array_values(array_filter([
            ['heading' => null, 'links' => [
                self::link('Dashboard', 'dashboard', 'dashboard'),
                ...($isOfficer ? [self::link('Inquiries', 'inbox', 'inquiries')] : []),
            ]],
            ['heading' => 'Add or update', 'links' => $isManager ? [
                self::link('Announcements', 'megaphone', 'announcements'),
                self::link('Events', 'camera', 'events'),
                self::link('Important dates', 'calendar', 'important-dates'),
                self::link('Degree programs', 'graduation', 'degree-faculties', ['degree-levels']),
                self::link('Courses', 'book', 'courses'),
                self::link('Medalists and positions', 'award', 'achievers'),
                self::link('Graduate stories', 'quote', 'success-stories'),
                self::link('Faculty and staff', 'users', 'faculty'),
            ] : []],
            ['heading' => 'Text and photos on pages', 'links' => $isManager ? array_map(self::editorLink(...), ['home', 'admissions', 'about', 'facilities', 'contact', 'headings']) : []],
            ['heading' => 'On every page', 'links' => $isManager ? array_map(self::editorLink(...), ['frame', 'search']) : []],
            ['heading' => 'Admin', 'links' => [
                self::link('Recently deleted', 'trash', 'trash'),
                ...($isSuperAdmin ? [
                    self::link('Admin users', 'shield', 'users'),
                    self::link('Activity log', 'history', 'activity-logs'),
                ] : []),
            ]],
        ], fn (array $group): bool => $group['links'] !== []));
    }

    /**
     * The editor that holds a section.
     */
    public static function editorOf(string $page, string $section): ?string
    {
        foreach (array_keys(self::EDITORS) as $editor) {
            if (in_array("{$page}.{$section}", self::sectionKeys($editor), true)) {
                return $editor;
            }
        }

        return null;
    }

    /**
     * The sections of an editor that a user may change.
     *
     * @return array<string, array{title: string, page: string, section: string, url: string}>
     */
    public static function sections(string $editor, User $user): array
    {
        $sections = [];

        foreach (self::sectionKeys($editor) as $key) {
            [$page, $section] = explode('.', $key);

            if (self::isOpenTo($page, $user)) {
                $sections[$key] = [
                    'title' => config("pages.{$page}.sections.{$section}.title"),
                    'page' => $page,
                    'section' => $section,
                    'url' => route('admin.pages.edit', [$page, $section]),
                ];
            }
        }

        return $sections;
    }

    /**
     * Some pages, such as the contact details, are only open to one role.
     */
    public static function isOpenTo(string $page, User $user): bool
    {
        $role = config("pages.{$page}.role");

        return $role === null || $user->hasRole($role);
    }

    /**
     * @return list<string>
     */
    private static function sectionKeys(string $editor): array
    {
        return collect(self::EDITORS[$editor]['sections'])
            ->flatMap(fn (string $key): array => Str::contains($key, '.') ? [$key] : array_map(fn (string $section): string => "{$key}.{$section}", array_keys(config("pages.{$key}.sections"))))
            ->all();
    }

    /**
     * @param  list<string>  $alsoActive  Other lists that are part of the same page
     * @return array{label: string, icon: string, url: string, active: bool, route: string}
     */
    private static function link(string $label, string $icon, string $name, array $alsoActive = []): array
    {
        $route = $name === 'dashboard' ? 'admin.dashboard' : "admin.{$name}.index";

        return [
            'label' => $label,
            'icon' => $icon,
            'url' => route($route),
            'active' => request()->routeIs($name === 'dashboard' ? $route : array_map(fn (string $list): string => "admin.{$list}.*", [$name, ...$alsoActive])),
            'route' => $route,
        ];
    }

    /**
     * @return array{label: string, icon: string, url: string, active: bool, route: string}
     */
    private static function editorLink(string $editor): array
    {
        return [
            'label' => self::EDITORS[$editor]['title'],
            'icon' => self::EDITORS[$editor]['icon'],
            'url' => route('admin.pages.edit', $editor),
            'active' => $editor === self::current(),
            'route' => 'admin.pages.edit',
        ];
    }

    private static function current(): ?string
    {
        if (request()->routeIs('admin.sliders.*')) {
            return 'home';
        }

        $page = request()->route('page');
        $section = request()->route('section');

        return match (true) {
            ! request()->routeIs('admin.pages.*') => null,
            $section !== null => self::editorOf($page, $section),
            isset(self::EDITORS[$page]) => $page,
            default => null,
        };
    }
}
