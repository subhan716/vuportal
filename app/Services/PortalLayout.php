<?php

namespace App\Services;

use App\Models\Course;
use App\Models\SiteSetting;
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
        return once(fn (): array => [
            [
                'id' => 'programs',
                'label' => 'Programs',
                'active' => request()->routeIs('programs.*'),
                'columns' => [
                    [
                        'heading' => 'Virtual University degrees',
                        'links' => array_map(fn (array $faculty): array => [
                            'label' => $faculty['name'],
                            'url' => route('home').'#faculty-'.$faculty['slug'],
                        ], config('portal.faculties')),
                    ],
                    [
                        'heading' => 'CCI professional courses',
                        'links' => Course::active()->get(['title', 'slug'])->map(fn (Course $course): array => [
                            'label' => $course->title,
                            'url' => route('programs.show', $course->slug),
                        ])->all(),
                    ],
                ],
            ],
            [
                'id' => 'campus',
                'label' => 'Campus',
                'active' => request()->routeIs('campus.tour', 'campus.faculty', 'campus.facilities', 'campus.gallery', 'campus.event'),
                'columns' => [[
                    'heading' => null,
                    'links' => [
                        ['label' => 'Railway Road tour', 'url' => route('campus.tour', 'railway-road')],
                        ['label' => 'Shahabpura tour', 'url' => route('campus.tour', 'shahabpura')],
                        ['label' => 'Facilities', 'url' => route('campus.facilities')],
                        ['label' => 'Faculty and staff', 'url' => route('campus.faculty')],
                        ['label' => 'Events and gallery', 'url' => route('campus.gallery')],
                    ],
                ]],
            ],
            [
                'id' => 'achievements',
                'label' => 'Achievements',
                'active' => request()->routeIs('campus.gold-medalists', 'campus.position-holders', 'success-stories.*'),
                'columns' => [[
                    'heading' => null,
                    'links' => [
                        ['label' => 'Gold medalists', 'url' => route('campus.gold-medalists')],
                        ['label' => 'Position holders', 'url' => route('campus.position-holders')],
                        ['label' => 'Graduate stories', 'url' => route('home').'#stories'],
                    ],
                ]],
            ],
            [
                'id' => 'about',
                'label' => 'About',
                'active' => request()->routeIs('about.*', 'contact'),
                'columns' => [[
                    'heading' => null,
                    'links' => [
                        ['label' => 'Welcome message', 'url' => route('about.page', 'welcome')],
                        ['label' => 'CEO message', 'url' => route('about.page', 'ceo-message')],
                        ['label' => 'Affiliations', 'url' => route('about.page', 'affiliations')],
                        ['label' => 'HEC harassment policy', 'url' => route('about.page', 'harassment-policy')],
                        ['label' => 'Contact', 'url' => route('contact')],
                    ],
                ]],
            ],
        ]);
    }

    /**
     * Contact details, taken from the admin panel's site settings.
     *
     * @return array{campuses: list<array{slug: string, name: string, address: string, phone: string, tel: string}>, email: string, vu_email: string, mobile: string, whatsapp: string}
     */
    public function contact(): array
    {
        return once(function (): array {
            $settings = SiteSetting::where('group', 'contact')->pluck('value', 'key');
            $mobile = $settings->get('campus_mobile') ?: '+92 300 8678909';

            return [
                'campuses' => array_map(function (array $campus) use ($settings): array {
                    $phone = $settings->get($campus['phone_setting']) ?: $campus['phone'];

                    return [...$campus, 'phone' => $phone, 'tel' => $this->dialable($phone)];
                }, config('portal.campuses')),
                'email' => $settings->get('primary_email') ?: 'info@cci.edu.pk',
                'vu_email' => $settings->get('vu_email') ?: 'pskt01@vu.edu.pk',
                'mobile' => $mobile,
                'whatsapp' => 'https://wa.me/'.ltrim($this->dialable($mobile), '+'),
            ];
        });
    }

    /**
     * Reduce a number range such as "+92 52 4598908 - 10" to its first dialable number.
     */
    private function dialable(string $phone): string
    {
        return preg_replace('/[^\d+]/', '', Str::before($phone, '-'));
    }
}
