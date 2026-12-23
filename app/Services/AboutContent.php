<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Collection;

/**
 * Text of the About pages, edited in the admin panel's site settings. A setting
 * that is missing or blank falls back to the original cci.edu.pk text.
 */
class AboutContent
{
    private const WELCOME = <<<'TEXT'
        Dear VU students, welcome and congratulations on your acceptance to the Virtual University of Pakistan.

        We are thrilled that you will be joining our vibrant family! We are committed to helping you create a positive university experience, which we hope will be one of the best experiences of your life!

        Successful students tend to take advantage of the numerous opportunities VU offers. It is our hope you will do the same.

        As a new student at VU, you are bound to have questions. Orientation is designed around you, helping to uncover the answers to the questions you have, and providing you information about campus resources, programs and services. By the time you leave orientation, you’ll be on your way to becoming a successful VU student.

        You will learn a lot about VU at Orientation. The program is an opportunity for you to learn how to navigate campus and will introduce CCI community.

        During the program you will begin to build a network of resources that will help you to start your VU journey on the right path.
        TEXT;

    private const CEO = <<<'TEXT'
        Establishment of Virtual University in March 2002 by the Government of Pakistan is a dream come true both for the male and female students aspiring higher education (working or home based) and their parents.

        We are all aware that IT revolution has impacted the field of education all over the world. Online universities are extending around the world and offering degree programs at a fraction of the cost of conventional universities.

        Underdeveloped countries like ours need to spread Higher Education on emergency bases, and it is not possible for the Government to establish universities all over Pakistan to accommodate large number of students and provide them quality education and afford world class professors.

        Virtual University of Pakistan provides quality education from Gwadar to Gilgit.
        TEXT;

    /**
     * Label, field type and original value of every About setting, by key.
     *
     * @return array<string, array{label: string, type: string, value: string}>
     */
    public static function defaults(): array
    {
        $affiliations = collect(config('portal.affiliations'))
            ->map(fn (string $description, string $name): string => $name."\n".$description)
            ->implode("\n\n");

        return array_map(fn (array $setting): array => array_combine(['label', 'type', 'value'], $setting), [
            'welcome_message' => ['Welcome message (leave an empty line between paragraphs)', 'textarea', self::WELCOME],
            'ceo_message' => ['CEO message (leave an empty line between paragraphs; the first one also appears on the homepage)', 'textarea', self::CEO],
            'welcome_topics' => ['Welcome page: orientation topics (one per line)', 'textarea', "Your major\nYour schedule of classes\nFinancial aid and scholarships\nBooks & DVDs\nTutoring"],
            'ceo_offers' => ['CEO page: what Virtual University offers (one per line)', 'textarea', "Internationally recognized degree\nAffordable fee\nCountry’s best professors\nEducation to both males and females in their home towns"],
            'affiliations' => ['Affiliations (name on the first line, description below it, then an empty line)', 'textarea', $affiliations],
            'focal_railway_name' => ['Harassment focal person, Railway Road: name', 'text', 'Ms. Memoona Ilyas'],
            'focal_railway_phone' => ['Harassment focal person, Railway Road: phone', 'text', '052 4598908-09'],
            'focal_railway_email' => ['Harassment focal person, Railway Road: email', 'text', 'memoona@cci.edu.pk'],
            'focal_shahabpura_name' => ['Harassment focal person, Shahabpura: name', 'text', 'Ms. Fatima Jawad'],
            'focal_shahabpura_phone' => ['Harassment focal person, Shahabpura: phone', 'text', '052 3258906-07'],
            'focal_shahabpura_email' => ['Harassment focal person, Shahabpura: email', 'text', 'fatima@cci.edu.pk'],
        ]);
    }

    public function text(string $key): string
    {
        $values = once(fn (): Collection => SiteSetting::where('group', 'about')->pluck('value', 'key'));

        return trim((string) $values->get($key)) ?: self::defaults()[$key]['value'];
    }

    /**
     * @return list<string>
     */
    public function paragraphs(string $key): array
    {
        return array_values(array_filter(array_map(trim(...), preg_split('/\R\h*\R/u', $this->text($key)))));
    }

    /**
     * @return list<string>
     */
    public function lines(string $key): array
    {
        return array_values(array_filter(array_map(trim(...), preg_split('/\R/u', $this->text($key)))));
    }

    /**
     * @return list<array{name: string, description: string}>
     */
    public function affiliations(): array
    {
        return array_map(function (string $block): array {
            [$name, $description] = array_pad(preg_split('/\R/u', $block, 2), 2, '');

            return ['name' => trim($name), 'description' => trim($description)];
        }, $this->paragraphs('affiliations'));
    }
}
