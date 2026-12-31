<?php

namespace Tests\Feature;

use App\Models\Achiever;
use App\Models\Event;
use App\Models\ImportantDate;
use App\Models\Slider;
use App\Services\PortalLayout;
use App\Services\TextRepair;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Carbon::setTestNow('2026-08-14 12:00:00');
    }

    public function test_it_renders_without_any_database_content(): void
    {
        $this->get('/')->assertOk()->assertDontSee('id="achievers"', false)->assertDontSee('id="campus-life"', false);
    }

    public function test_every_page_has_a_whatsapp_button_for_phones_and_tablets(): void
    {
        $button = '<a href="'.app(PortalLayout::class)->contact()['whatsapp'].'" target="_blank" rel="noopener" data-whatsapp-button';

        foreach (['home', 'admissions', 'contact'] as $page) {
            $this->get(route($page))->assertOk()->assertSee($button, false);
        }
    }

    public function test_notice_shows_the_nearest_upcoming_date(): void
    {
        ImportantDate::create(['date_label' => '05-OCT-2026', 'title' => 'Classes begin']);
        ImportantDate::create(['date_label' => '15-SEP-2026', 'title' => 'Last date to apply']);
        ImportantDate::create(['date_label' => '06-JUL-2026', 'title' => 'Admissions open']);

        $this->get('/')->assertSee('15 September 2026')
            ->assertViewHas('notice', fn (ImportantDate $notice): bool => $notice->title === 'Last date to apply')
            ->assertSee('Admissions open (passed)');
    }

    public function test_a_date_is_still_shown_on_the_day_itself(): void
    {
        ImportantDate::create(['date_label' => '14-AUG-2026', 'title' => 'Independence day']);

        $this->get('/')->assertSee('Independence day');
    }

    public function test_notice_is_hidden_when_no_valid_upcoming_date_exists(): void
    {
        ImportantDate::create(['date_label' => '06-JUL-2026', 'title' => 'Admissions open']);
        ImportantDate::create(['date_label' => null, 'title' => 'DigiSkills link']);
        ImportantDate::create(['date_label' => 'SOON', 'title' => 'Undated notice']);
        ImportantDate::create(['date_label' => '15-SEP-2026', 'title' => 'Hidden notice', 'is_active' => false]);

        $this->get('/')->assertOk()->assertDontSee('Next academic date');
    }

    public function test_event_total_counts_only_active_records(): void
    {
        foreach ([true, true, false] as $index => $active) {
            Event::create(['title' => "Event {$index}", 'slug' => "event-{$index}", 'thumbnail_path' => 'images/none.jpg', 'is_active' => $active]);
        }

        $this->get('/')->assertViewHas('stats', fn (array $stats): bool => $stats['events'] === 2)
            ->assertSee('Browse all 2 events')->assertDontSee('HEC Recognized');
    }

    public function test_medalist_gallery_keeps_position_holders_separate(): void
    {
        $record = ['degree' => 'Gold medalist in BSCS', 'cgpa' => '3.96'];
        Achiever::create([...$record, 'type' => 'gold_medalist', 'name' => 'Listed Medalist']);
        Achiever::create([...$record, 'type' => 'gold_medalist', 'name' => 'Hidden Medalist', 'is_active' => false]);
        Achiever::create([...$record, 'type' => 'position_holder', 'name' => 'Position Holder Person']);

        $this->get('/')->assertSee('Listed Medalist')->assertSee('3.96')->assertSee('All 1 gold medalists')
            ->assertDontSee('Hidden Medalist')
            ->assertViewHas('medalists', fn ($medalists): bool => $medalists->pluck('name')->all() === ['Listed Medalist'])
            ->assertViewHas('positionHolders', fn ($holders): bool => $holders->pluck('name')->all() === ['Position Holder Person']);
    }

    public function test_only_the_first_twelve_position_holders_are_shown(): void
    {
        foreach (range(13, 1) as $place) {
            Achiever::create(['type' => 'position_holder', 'name' => "Holder {$place}", 'degree' => '2nd Position in BSCS', 'convocation_group' => '7th Convocation', 'image_path' => 'images/test.jpg', 'sort_order' => $place]);
        }

        $this->get('/')->assertOk()
            ->assertViewHas('positionHolders', fn ($holders): bool => $holders->pluck('sort_order')->all() === range(1, 12));
    }

    public function test_hero_shows_active_slides_in_admin_order(): void
    {
        Slider::create(['title' => 'Second slide', 'image_path' => 'images/b.jpg', 'sort_order' => 2]);
        Slider::create(['title' => 'First slide', 'image_path' => 'images/a.jpg', 'sort_order' => 1]);
        Slider::create(['title' => 'Hidden slide', 'image_path' => 'images/c.jpg', 'sort_order' => 3, 'is_active' => false]);

        $this->get('/')->assertSeeInOrder(['Show photo 1: First slide', 'Show photo 2: Second slide'])->assertDontSee('Hidden slide');
    }

    public function test_admissions_are_offered_as_information_only(): void
    {
        $this->get('/')->assertOk()->assertSee('Admission information')->assertDontSee('Admissions inquiry')->assertDontSee('How to apply');
    }

    public function test_imported_text_encoding_is_repaired(): void
    {
        $this->assertSame('Haroon’s café', TextRepair::encoding("Haroon\u{E2}\u{80}\u{99}s café"));
    }

    public function test_the_header_names_the_university_and_the_footer_names_the_institute(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();
        [$header, $rest] = explode('</header>', $html, 2);
        $header = substr($header, strpos($header, '<header'));

        $this->assertStringContainsString('Virtual University, Sialkot', $header);
        $this->assertStringNotContainsString('Computer Connection', $header);
        $this->assertStringContainsString('Computer Connection Institute', substr($rest, strpos($rest, '<footer')));
    }
}
