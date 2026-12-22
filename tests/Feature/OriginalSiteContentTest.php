<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Event;
use App\Models\SiteSetting;
use Database\Seeders\OriginalSiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OriginalSiteContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_seeder_restores_course_outlines_and_can_run_twice(): void
    {
        $this->seed(OriginalSiteContentSeeder::class);
        $this->seed(OriginalSiteContentSeeder::class);

        $this->assertSame(9, Course::count());
        $this->assertSame(6, Course::where('slug', 'it-office')->sole()->modules()->count());
        $this->get(route('programs.show', 'peachtree'))->assertOk()->assertSee('Employees and Payroll')->assertSee('2 months')->assertSee('Course outline')->assertSee('Other CCI courses');
        $this->get(route('programs.show', 'ccna'))->assertOk()->assertSee('Cisco Certified')->assertDontSee('Course outline');
        $this->get(route('programs.show', 'ielts'))->assertOk()->assertSee('Expand your professional vocabulary')->assertDontSee('Enroll');
    }

    public function test_seeder_removes_footer_text_and_garbled_quotes_from_events(): void
    {
        $event = Event::create([
            'title' => 'Training', 'slug' => 'training', 'thumbnail_path' => 'images/a.jpg', 'legacy_path' => 'other_page/campus_life/9_teacher_worksop.html',
            'description' => "A free workshop for the city\u{E2}\u{80}\u{99}s teachers. consisting of 360 computer systems, computer Labs",
        ]);

        $this->seed(OriginalSiteContentSeeder::class);
        $this->seed(OriginalSiteContentSeeder::class);

        $this->assertSame("Teachers’ Training Workshop\n\nA free workshop for the city’s teachers.", $event->fresh()->description);
    }

    public function test_admissions_page_follows_the_session_setting(): void
    {
        $this->seed(OriginalSiteContentSeeder::class);
        $this->get('/admissions')->assertOk()->assertSee('Spring 2027 admissions are open')->assertSee('Supply Chain Management');

        SiteSetting::where('key', 'admissions_session')->update(['value' => null]);
        $this->get('/admissions')->assertOk()->assertDontSee('admissions are open');
        $this->get('/')->assertOk()->assertDontSee('admissions are open');
    }
}
