<?php

namespace Tests\Feature;

use App\Models\DegreeFaculty;
use App\Models\DegreeLevel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDegreesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));
    }

    public function test_a_faculty_can_be_added_changed_and_hidden(): void
    {
        $this->assertSame(5, DegreeFaculty::count());
        $details = ['name' => 'Law', 'subjects' => "Civil Law\nCriminal Law", 'levels' => 'BS', 'photo_focus' => '30', 'is_active' => '1'];
        $this->post(route('admin.degree-faculties.store'), $details)->assertSessionHasErrors('photo');
        $this->post(route('admin.degree-faculties.store'), [...$details, 'photo' => UploadedFile::fake()->image('a.jpg'), 'poster' => UploadedFile::fake()->image('b.jpg')])->assertSessionHasNoErrors();
        $law = DegreeFaculty::where('slug', 'law')->sole();
        $poster = str_replace('storage/', '', $law->poster_path);

        $this->get('/')->assertOk()->assertSee('Criminal Law')->assertSee('object-position: 30% 50%', false);
        $this->get(route('admissions'))->assertOk()->assertSee('Law poster');

        $this->put(route('admin.degree-faculties.update', $law), [...$details, 'remove_poster' => '1'])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($poster);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $law->photo_path));
        $this->get(route('admissions'))->assertDontSee('Law poster');

        $this->put(route('admin.degree-faculties.update', $law), [...$details, 'is_active' => null])->assertSessionHasNoErrors();
        $this->get('/')->assertDontSee('Criminal Law');
        $this->get(route('admin.degree-faculties.index'))->assertOk()->assertSee(['Law: hidden', 'Civil Law']);
    }

    public function test_both_lists_can_be_reordered_by_dragging(): void
    {
        $page = $this->get(route('admin.degree-faculties.index'))->assertOk()->assertSee([route('admin.lists.order', 'degree-faculties'), route('admin.lists.order', 'degree-levels')])->getContent();
        $this->assertSame(2, substr_count($page, 'data-sortable'));

        $levels = DegreeLevel::orderBy('sort_order')->pluck('name')->all();
        $faculties = DegreeFaculty::orderBy('sort_order')->get();
        $this->put(route('admin.lists.order', 'degree-faculties'), ['ids' => $faculties->reverse()->pluck('id')->values()->all()])->assertRedirect(route('admin.degree-faculties.index'));

        $names = $faculties->reverse()->pluck('name')->values()->all();
        $this->get(route('admin.degree-faculties.index'))->assertSeeInOrder($names);
        $this->get('/')->assertSeeInOrder($names);
        $this->assertSame($levels, DegreeLevel::orderBy('sort_order')->pluck('name')->all());
    }

    public function test_programs_by_level_reach_the_site_and_search(): void
    {
        $level = DegreeLevel::where('name', 'MS and MBA')->sole();
        $this->get(route('admin.degree-levels.edit', $level))->assertOk()->assertSee('MS Computer Science');
        $this->put(route('admin.degree-levels.update', $level), ['name' => 'Masters', 'programs' => "MBA\nMS Zebra Studies", 'url' => 'javascript:alert(1)'])->assertSessionHasErrors('url');
        $this->put(route('admin.degree-levels.update', $level), ['name' => 'Masters', 'programs' => "MBA\nMS Zebra Studies", 'is_active' => '1'])->assertSessionHasNoErrors();
        $ids = DegreeLevel::orderBy('sort_order')->pluck('id');
        $this->put(route('admin.lists.order', 'degree-levels'), ['ids' => [$ids[1], $level->id, ...$ids->slice(2)]])->assertRedirect(route('admin.degree-faculties.index'));

        $this->get(route('admissions'))->assertSeeInOrder(['BS degrees', 'Masters', 'MS Zebra Studies']);
        $this->get('/')->assertSee('MS Zebra Studies');
        $this->get(route('search', ['query' => 'zebra']))->assertSee('MS Zebra Studies')->assertSee('Masters');

        $this->delete(route('admin.degree-levels.destroy', $level))->assertRedirect();
        $this->get(route('admissions'))->assertDontSee('MS Zebra Studies');
    }

    public function test_programs_open_their_page_on_the_university_site(): void
    {
        $address = 'https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=';
        $links = DegreeLevel::all()->mapWithKeys(fn (DegreeLevel $level): array => [$level->name => array_column($level->programLinks(), 'url', 'name')]);
        $this->assertSame([$address.'4', $address.'349', $address.'191'], [$links['BS degrees']['Computer Science'], $links['Associate degrees (ADP)']['Computer Science'], $links['Diplomas']['Computer Science']]);
        $this->assertCount(72, $links->flatten()->filter()->unique());

        foreach (['/', route('admissions')] as $page) {
            $this->get($page)->assertOk()->assertSee('<a href="'.$address.'4" target="_blank"', false)->assertDontSee('| https://')->assertSee('MS Computer Science');
        }
        $this->get(route('search', ['query' => 'zoology']))->assertSee('/admissions#level-', false)->assertDontSee('vu.edu.pk/AboutUs')->assertDontSee('| https://');

        $level = DegreeLevel::where('name', 'B.Ed.')->sole();
        foreach (['B.Ed. | javascript:alert(1)', 'B.Ed. | ', '| https://www.vu.edu.pk'] as $line) {
            $this->put(route('admin.degree-levels.update', $level), ['name' => 'B.Ed.', 'programs' => $line, 'is_active' => '1'])->assertSessionHasErrors('programs');
        }
        $this->put(route('admin.degree-levels.update', $level), ['name' => 'B.Ed.', 'programs' => "B.Ed. New | https://example.com/new\nB.Ed. Plain", 'is_active' => '1'])->assertSessionHasNoErrors();
        $this->get(route('admissions'))->assertSee('href="https://example.com/new"', false)->assertSee('B.Ed. Plain');
    }
}
