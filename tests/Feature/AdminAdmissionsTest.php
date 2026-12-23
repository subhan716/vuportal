<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\PageContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAdmissionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));
    }

    public function test_every_section_opens_and_saves_unchanged_wording_without_storing_it(): void
    {
        foreach (config('pages.admissions.sections') as $section => $details) {
            $this->get(route('admin.pages.edit', ['admissions', $section]))->assertOk()->assertSee($details['title']);
            $values = collect($details['fields'])->reject(fn (array $field): bool => $field['type'] === 'photo')->map(fn (array $field): string => $field['default'])->all();
            $this->put(route('admin.pages.update', ['admissions', $section]), $values)->assertSessionHasNoErrors();
        }

        $this->assertDatabaseMissing('site_settings', ['group' => 'pages']);
    }

    public function test_changes_appear_on_the_admissions_page_and_homepage(): void
    {
        $this->get(route('admissions'))->assertOk()->assertDontSee('admissions are open');
        $this->save('top', ['session' => 'Fall 2027']);
        $this->save('apply', ['requirements' => "A blue pen\n\nA smile"]);
        $this->save('short_courses', ['short_courses' => "Robotics | 3 months\nChess"]);
        $this->save('programs', ['routes' => 'Evening route | For workers.']);

        $this->get(route('admissions'))->assertSee(['Fall 2027 admissions are open', 'A blue pen', 'A smile', 'Robotics', '3 months', 'Chess', 'Evening route', 'For workers.'])
            ->assertSee('<title>Admissions Fall 2027 - Virtual University Sialkot</title>', false)
            ->assertDontSee(['Video Editing', 'Valid CNIC or B-Form number']);
        $this->get('/')->assertSee(['Robotics', 'Evening route'])->assertDontSee('Video Editing');
        $this->get(route('search', ['query' => 'robotics']))->assertSee('Robotics');

        $this->put(route('admin.pages.update', ['admissions', 'apply']), ['procedure_url' => 'javascript:alert(1)'])->assertSessionHasErrors('procedure_url');
    }

    /**
     * @param  array<string, string>  $changes
     */
    private function save(string $section, array $changes): void
    {
        $content = new PageContent('admissions');
        $values = collect(config("pages.admissions.sections.{$section}.fields"))->map(fn (array $field, string $key): string => $content->text($key))->all();
        $this->put(route('admin.pages.update', ['admissions', $section]), [...$values, ...$changes])->assertSessionHasNoErrors();
    }
}
