<?php

namespace Tests\Feature;

use App\Models\ImportantDate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminImportantDatesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->travelTo('2026-12-23 12:00:00');
        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));
    }

    public function test_dates_are_listed_by_date_and_the_nearest_one_leads_the_homepage(): void
    {
        foreach (['2027-03-01' => 'Classes begin', '2027-02-01' => 'Admissions open', '2026-08-14' => 'Independence day'] as $date => $title) {
            $this->post(route('admin.important-dates.store'), ['type' => 'date', 'date' => $date, 'title' => $title, 'is_active' => '1'])->assertSessionHasNoErrors();
        }

        $this->assertSame(['14-AUG-2026', '01-FEB-2027', '01-MAR-2027'], ImportantDate::active()->pluck('date_label')->all());
        $this->get(route('admin.important-dates.index'))->assertOk()->assertSeeInOrder(['2 upcoming', '1 passed', 'In 40 days', 'Admissions open', 'Next on the homepage', 'Classes begin', 'Passed', 'Independence day', '131 days ago']);
        $this->get(route('home'))->assertViewHas('notice', fn (ImportantDate $notice): bool => $notice->title === 'Admissions open');
    }

    public function test_the_countdown_follows_the_day_in_pakistan(): void
    {
        // Already the 24th in Pakistan.
        $this->travelTo('2026-12-23 20:00:00');

        foreach (['24-DEC-2026' => 'Today', '25-DEC-2026' => 'Tomorrow', '23-DEC-2026' => 'Yesterday', '03-JAN-2027' => 'In 10 days', 'soon' => null] as $label => $countdown) {
            $this->assertSame($countdown, (new ImportantDate(['date_label' => $label]))->countdown());
        }
    }

    public function test_a_link_needs_a_web_address_and_no_date(): void
    {
        $this->post(route('admin.important-dates.store'), ['type' => 'link', 'title' => 'DigiSkills', 'url' => 'javascript:alert(1)'])->assertSessionHasErrors('url');
        $this->post(route('admin.important-dates.store'), ['type' => 'link', 'title' => 'DigiSkills', 'url' => 'https://digiskills.pk/', 'is_active' => '1'])->assertSessionHasNoErrors();

        $this->get(route('contact'))->assertSeeInOrder(['Useful links', 'DigiSkills']);
    }

    public function test_a_date_can_be_changed_hidden_and_deleted(): void
    {
        $item = ImportantDate::create(['date_label' => '01-FEB-2027', 'title' => 'Admissions open', 'is_active' => true]);
        $this->get(route('admin.important-dates.edit', $item))->assertOk()->assertSee('value="2027-02-01"', false);

        $this->put(route('admin.important-dates.update', $item), ['type' => 'date', 'date' => '', 'title' => 'Admissions open'])->assertSessionHasErrors('date');
        $this->put(route('admin.important-dates.update', $item), ['type' => 'date', 'date' => '2027-02-15', 'title' => 'Admissions open'])->assertSessionHasNoErrors();
        $this->assertSame('15-FEB-2027', $item->fresh()->date_label);
        $this->get(route('home'))->assertDontSee('Admissions open');

        $this->delete(route('admin.important-dates.destroy', $item))->assertRedirect();
        $this->assertModelMissing($item);
    }
}
