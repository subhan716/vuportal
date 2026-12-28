<?php

namespace App\Services;

use App\Models\Course;
use App\Models\DegreeFaculty;
use Illuminate\Support\Str;

class PortalLayout
{
    /**
     * Navigation shared by the desktop menu, mobile menu and footer.
     *
     * @return list<array{id: string, label: string, active: bool, columns: list<array{heading: ?string, links: list<array{label: string, url: string}>}>}>
     */
    public function navigation(): array
    {
        $menu = fn (string $key): string => $this->labels()->text("menu_{$key}");

        return once(fn (): array => [
            [
                'id' => 'programs',
                'label' => $menu('programs'),
                'active' => request()->routeIs('programs.*'),
                'columns' => [
                    [
                        'heading' => $menu('degrees'),
                        'links' => DegreeFaculty::active()->get(['name', 'slug'])->map(fn (DegreeFaculty $faculty): array => [
                            'label' => $faculty->name,
                            'url' => route('home').'#faculty-'.$faculty->slug,
                        ])->all(),
                    ],
                    [
                        'heading' => $menu('courses'),
                        'links' => Course::active()->get(['title', 'slug'])->map(fn (Course $course): array => [
                            'label' => $course->title,
                            'url' => route('programs.show', $course->slug),
                        ])->all(),
                    ],
                ],
            ],
            [
                'id' => 'campus',
                'label' => $menu('campus'),
                'active' => request()->routeIs('campus.tour', 'campus.faculty', 'campus.facilities', 'campus.gallery', 'campus.event'),
                'columns' => [[
                    'heading' => null,
                    'links' => [
                        ...array_map(fn (array $campus): array => ['label' => $this->tourName($campus['name']), 'url' => route('campus.tour', $campus['slug'])], $this->contact()['campuses']),
                        ['label' => $menu('facilities'), 'url' => route('campus.facilities')],
                        ['label' => $menu('faculty'), 'url' => route('campus.faculty')],
                        ['label' => $menu('gallery'), 'url' => route('campus.gallery')],
                    ],
                ]],
            ],
            [
                'id' => 'achievements',
                'label' => $menu('achievements'),
                'active' => request()->routeIs('campus.gold-medalists', 'campus.position-holders', 'success-stories.*'),
                'columns' => [[
                    'heading' => null,
                    'links' => [
                        ['label' => $menu('medalists'), 'url' => route('campus.gold-medalists')],
                        ['label' => $menu('positions'), 'url' => route('campus.position-holders')],
                        ['label' => $menu('stories'), 'url' => route('home').'#stories'],
                    ],
                ]],
            ],
            [
                'id' => 'about',
                'label' => $menu('about'),
                'active' => request()->routeIs('about.*', 'contact'),
                'columns' => [[
                    'heading' => null,
                    'links' => [
                        ['label' => $menu('welcome'), 'url' => route('about.page', 'welcome')],
                        ['label' => $menu('ceo'), 'url' => route('about.page', 'ceo-message')],
                        ['label' => $menu('affiliations'), 'url' => route('about.page', 'affiliations')],
                        ['label' => $menu('policy'), 'url' => route('about.page', 'harassment-policy')],
                        ['label' => $menu('contact'), 'url' => route('contact')],
                    ],
                ]],
            ],
        ]);
    }

    /**
     * Name of a campus tour in the menu and in search, such as "Shahabpura tour".
     */
    public function tourName(string $campus): string
    {
        return $this->labels()->text('label_tour', [':campus' => Str::chopEnd($campus, ' Campus')]);
    }

    /**
     * The one address search engines should list for this page, whichever host or extra parameters it was opened with.
     */
    public function canonicalUrl(): string
    {
        $page = request()->routeIs('campus.gallery', 'campus.gold-medalists', 'campus.position-holders') ? request()->integer('page') : 1;

        return $this->publicUrl(request()->getPathInfo()).($page > 1 ? "?page={$page}" : '');
    }

    /**
     * Full address of a path on the site's official host, set as APP_URL.
     */
    public function publicUrl(string $path): string
    {
        return rtrim(config('app.url'), '/').'/'.trim($path, '/');
    }

    /**
     * Headings and labels of the pages that have no editor of their own, and the menu names.
     */
    public function labels(): PageContent
    {
        return once(fn (): PageContent => new PageContent('other'));
    }

    /**
     * Site-wide names, numbers and links, edited in the admin panel's site settings.
     */
    public function settings(): PageContent
    {
        return once(fn (): PageContent => new PageContent('settings'));
    }

    /**
     * @return array{campuses: list<array{slug: string, name: string, code: string, address: string, phone: string, tel: string, whatsapp: string, whatsapp_url: string, map: string, video: string, video_site: string, video_player: string}>, email: string, vu_email: string, mobile: string, whatsapp: string}
     */
    public function contact(): array
    {
        return once(function (): array {
            $settings = $this->settings();

            return [
                'campuses' => [$this->campus('railway-road', 'railway'), $this->campus('shahabpura', 'shahabpura')],
                'email' => $settings->text('email'),
                'vu_email' => $settings->text('vu_email'),
                'mobile' => $settings->text('mobile'),
                'whatsapp' => $this->whatsappUrl($settings->text('mobile')),
            ];
        });
    }

    /**
     * Social links by name, with the icon of the sites that have one.
     *
     * @return array<string, array{url: string, icon: string}>
     */
    public function social(): array
    {
        $icons = ['facebook' => 'fa-facebook', 'instagram' => 'fa-instagram', 'youtube' => 'fa-youtube-play', 'linkedin' => 'fa-linkedin', 'pinterest' => 'fa-pinterest-p', 'twitter' => 'fa-twitter'];

        return collect($this->settings()->pairs('social_links'))
            ->map(fn (string $url, string $name): array => ['url' => $url, 'icon' => $icons[Str::lower($name)] ?? 'fa-link'])
            ->all();
    }

    /**
     * @return array<string, string>
     */
    private function campus(string $slug, string $prefix): array
    {
        $text = fn (string $key): string => $this->settings()->text("{$prefix}_{$key}");
        $video = VideoLink::parse($text('video'));

        return [
            'slug' => $slug,
            'name' => $text('name'),
            'code' => $text('code'),
            'address' => $text('address'),
            'phone' => $text('phone'),
            'tel' => $this->dialable($text('phone')),
            'whatsapp' => $text('whatsapp'),
            'whatsapp_url' => $this->whatsappUrl($text('whatsapp')),
            'map' => $text('map'),
            'video' => $text('video'),
            'video_site' => $video['site'] ?? '',
            'video_player' => $video['player'] ?? '',
        ];
    }

    /**
     * WhatsApp needs the country code, so 0300 becomes 92300.
     */
    private function whatsappUrl(string $phone): string
    {
        $digits = preg_replace('/^00/', '', ltrim($this->dialable($phone), '+'));

        return 'https://wa.me/'.preg_replace('/^0/', '92', $digits);
    }

    /**
     * Reduce a number range such as "052 4598908-09-10" to its first number, with the country code so it also works abroad.
     */
    private function dialable(string $phone): string
    {
        $digits = preg_replace('/[^\d+]/', '', preg_replace('/(\h*-\h*\d{1,3})+$/', '', trim($phone)));

        return preg_replace('/^0(?!0)/', '+92', $digits);
    }
}
