<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Event;
use App\Models\SuccessStory;
use App\Services\PageContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchEngineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        config(['app.url' => 'https://www.cci.edu.pk']);
    }

    public function test_old_event_addresses_lead_to_the_new_event_page(): void
    {
        $this->createEvent('sports-gala', ['legacy_path' => 'other_page/campus_life/58-sports-gala-f23.html']);
        $this->createEvent('hidden', ['legacy_path' => 'other_page/campus_life/57_orientation-f23.html', 'is_active' => false]);

        $this->get('/other_page/campus_life/58-sports-gala-f23.html')->assertStatus(301)->assertRedirect(route('campus.event', 'sports-gala'));
        $this->get('/other_page/campus_life/57_orientation-f23.html')->assertNotFound();
        $this->get('/other_page/campus_life/unknown.html')->assertNotFound();
        $this->get('/other_page/campus_life/3_Rstaff.html')->assertStatus(301)->assertRedirect(route('campus.faculty'));
    }

    public function test_the_sitemap_lists_visible_pages_on_the_official_address(): void
    {
        $this->createEvent('sports-gala');
        $this->createEvent('hidden-event', ['is_active' => false]);
        Course::create(['title' => 'CCNA', 'slug' => 'ccna', 'sort_order' => 1, 'is_active' => true]);
        SuccessStory::create(['name' => 'With story', 'slug' => 'with-story', 'image_path' => 'images/ceo.jpg', 'target_url' => '/', 'content' => 'Story', 'sort_order' => 1, 'is_active' => true]);
        SuccessStory::create(['name' => 'Photo only', 'slug' => 'photo-only', 'image_path' => 'images/ceo.jpg', 'target_url' => '/', 'sort_order' => 2, 'is_active' => true]);

        $response = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml')->assertDontSee(['hidden-event', 'photo-only']);
        $this->assertNotFalse(simplexml_load_string($response->getContent()));
        $this->assertStringStartsWith('<?xml version="1.0" encoding="UTF-8"?>', $response->getContent());
        $this->assertStringNotContainsString('<?', file_get_contents(resource_path('views/sitemap.blade.php')), 'Servers with short_open_tag on would run this as PHP.');
        preg_match_all('#<loc>(.+)</loc>#', $response->getContent(), $matches);
        $addresses = $matches[1];

        $this->assertCount(17, $addresses);
        foreach (['/', '/admissions', '/campus-life/tours/shahabpura', '/about/ceo-message', '/programs/ccna', '/campus-life/events/sports-gala', '/success-stories/with-story'] as $path) {
            $this->assertContains('https://www.cci.edu.pk'.$path, $addresses);
        }
        foreach ($addresses as $address) {
            $this->app->forgetScopedInstances();
            $this->get(parse_url($address, PHP_URL_PATH))->assertOk()->assertSee('<link rel="canonical" href="'.$address.'">', false);
        }
    }

    public function test_every_address_follows_the_domain_the_site_is_set_to(): void
    {
        config(['app.url' => 'https://new.cci.edu.pk']);

        $this->get('/robots.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=UTF-8')->assertSee('Sitemap: https://new.cci.edu.pk/sitemap.xml');
        $this->get('/sitemap.xml')->assertSee('<loc>https://new.cci.edu.pk/admissions</loc>', false)->assertDontSee('www.cci.edu.pk');
        $this->get(route('home'))->assertSee('<link rel="canonical" href="https://new.cci.edu.pk/">', false)->assertDontSee('https://www.cci.edu.pk');
    }

    public function test_canonical_address_keeps_only_the_page_number(): void
    {
        $this->get('/campus-life/gallery?page=2&utm_source=facebook')->assertSee('<link rel="canonical" href="https://www.cci.edu.pk/campus-life/gallery?page=2">', false);
        $this->app->forgetScopedInstances();
        $this->get('/contact?page=2&fbclid=1')->assertSee('<link rel="canonical" href="https://www.cci.edu.pk/contact">', false);
    }

    public function test_search_and_missing_pages_stay_out_of_search_engines(): void
    {
        $this->get('/search?query=bs')->assertOk()->assertSee('<meta name="robots" content="noindex">', false)->assertDontSee('rel="canonical"', false);
        $this->get('/no-such-page')->assertNotFound()->assertSee('<meta name="robots" content="noindex">', false);
    }

    public function test_events_courses_and_graduates_describe_themselves(): void
    {
        $this->createEvent('sports-gala', ['title' => 'Sports Gala', 'description' => 'Students from both campuses "played" cricket, football and badminton. '.str_repeat('More was played after that. ', 20)]);
        Course::create(['title' => 'IELTS', 'slug' => 'ielts', 'sort_order' => 1, 'is_active' => true]);
        SuccessStory::create(['name' => 'Ahmed', 'slug' => 'ahmed', 'image_path' => 'images/ceo.jpg', 'target_url' => '/', 'content' => 'He studied in Sialkot.', 'sort_order' => 1, 'is_active' => true]);

        $event = $this->description(route('campus.event', 'sports-gala'));
        $this->assertStringStartsWith('Sports Gala, Virtual University Sialkot. Students from both campuses "played" cricket', $event);
        $this->assertLessThanOrEqual(160, mb_strlen($event));
        $this->assertSame('IELTS course at CCI in Sialkot.', $this->description(route('programs.show', 'ielts')));
        $this->assertSame('The success story of Ahmed, a graduate of Virtual University Sialkot. He studied in Sialkot.', $this->description(route('success-stories.show', 'ahmed')));
    }

    public function test_the_homepage_names_the_campus_and_the_university(): void
    {
        $page = $this->get(route('home'))->assertOk()
            ->assertSee('<title>Virtual University Sialkot | Computer Connection Institute (CCI)</title>', false)
            ->assertDontSee('google-site-verification');
        $this->assertMatchesRegularExpression('/<h1[^>]*>\s*<span[^>]*>Virtual University Sialkot Campus \(CCI\)</', $page->getContent());
        [$organization, $website] = $this->markup($page->getContent());

        $this->assertSame('Virtual University of Pakistan', $organization['parentOrganization']['name']);
        $this->assertSame(['PSKT01', 'PSKTEXM'], array_column($organization['department'], 'identifier'));
        $this->assertSame('https://www.cci.edu.pk/campus-life/tours/railway-road', $organization['department'][0]['url']);
        $this->assertSame(['CCI Virtual University Sialkot', 'https://www.cci.edu.pk/'], [$website['name'], $website['url']]);
        $this->assertContains('Computer Connection Institute', $website['alternateName']);
    }

    public function test_an_event_has_a_path_and_a_photo_for_shared_links(): void
    {
        $this->createEvent('gala', ['title' => 'Gala </script> "2023"']);

        $page = $this->get(route('campus.event', 'gala'))->assertOk()->assertSee('<meta property="og:image" content="'.asset('images/ceo.jpg').'">', false)->getContent();
        $trail = $this->markup($page)[1]['itemListElement'];

        $this->assertSame(['Home', 'Gala </script> "2023"'], [$trail[0]['name'], $trail[2]['name']]);
        $this->assertSame('https://www.cci.edu.pk/campus-life/events/gala', $trail[2]['item']);
        $this->assertStringContainsString('<meta property="og:title" content="Gala &lt;/script&gt; &quot;2023&quot; | Virtual University Sialkot">', $page);
    }

    public function test_the_search_console_code_is_shown_once_saved(): void
    {
        (new PageContent('settings'))->save('google_verification', 'abc"123');

        $this->get(route('home'))->assertSee('<meta name="google-site-verification" content="abc&quot;123">', false);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function markup(string $html): array
    {
        preg_match_all('~<script type="application/ld\+json">(.+?)</script>~s', $html, $matches);

        return array_map(fn (string $json): array => json_decode($json, true, flags: JSON_THROW_ON_ERROR), $matches[1]);
    }

    private function description(string $url): string
    {
        $this->app->forgetScopedInstances();
        preg_match('/<meta name="description" content="([^"]*)">/', $this->get($url)->assertOk()->getContent(), $match);

        return html_entity_decode($match[1], ENT_QUOTES);
    }

    /**
     * @param  array<string, mixed>  $values
     */
    private function createEvent(string $slug, array $values = []): Event
    {
        return Event::create([...['title' => 'Event', 'slug' => $slug, 'thumbnail_path' => 'images/ceo.jpg', 'sort_order' => 1, 'is_active' => true], ...$values]);
    }
}
