<?php

namespace Tests\Feature;

use App\Http\Middleware\SaveAllOrNothing;
use App\Models\ActivityLog;
use App\Models\ContactInquiry;
use App\Models\Course;
use App\Models\Event;
use App\Models\User;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class ErrorMessagesTest extends TestCase
{
    use RefreshDatabase;

    private const array INQUIRY = ['name' => 'Example Student', 'email' => 'student@example.com', 'inquiry' => 'When do classes begin?'];

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        config(['app.debug' => false]);
    }

    public function test_the_contact_form_explains_each_mistake_in_plain_words(): void
    {
        $this->from(route('contact'))->followingRedirects()
            ->post(route('contact.store'), ['phone' => 'call me', 'email' => 'student@', 'inquiry' => ''])
            ->assertSee(['Your message was not sent yet. Please correct the boxes marked in red below.', 'Please enter your name.', 'Please enter a full phone number', 'Please enter a full email address', 'Please write your question or message.'])
            ->assertSee('value="call me"', false);

        $this->post(route('contact.store'), [...self::INQUIRY, 'phone' => '+92 (300) 123-4567'])->assertSessionHasNoErrors();
        $this->assertDatabaseCount(ContactInquiry::class, 1);
    }

    public function test_a_failed_or_expired_contact_form_keeps_what_was_typed(): void
    {
        foreach (['Sorry, something went wrong and your message was not sent.' => new RuntimeException('secret detail'), 'The page was open too long, so nothing was sent.' => new TokenMismatchException] as $message => $failure) {
            ContactInquiry::flushEventListeners();
            ContactInquiry::creating(fn () => throw $failure);

            $this->post(route('contact.store'), self::INQUIRY)->assertRedirect(route('contact').'#inquiry-form');
            $this->get(route('contact'))->assertSee([$message, 'When do classes begin?'])->assertSee('value="Example Student"', false)->assertDontSee('secret detail');
        }

        ContactInquiry::flushEventListeners();
    }

    public function test_admins_are_told_why_something_was_not_saved(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));

        $this->from(route('admin.courses.create'))->followingRedirects()->post(route('admin.courses.store'), ['title' => ''])
            ->assertSee('Not saved yet. The title field is required.');

        Course::creating(fn () => throw new RuntimeException('secret detail'));
        $this->from(route('admin.courses.create'))->post(route('admin.courses.store'), ['title' => 'New course'])->assertRedirect(route('admin.courses.create'));
        $this->get(route('admin.courses.create'))->assertSee('Something went wrong, so nothing was saved.')->assertSee('value="New course"', false)->assertDontSee('secret detail');
        Course::flushEventListeners();
    }

    public function test_an_expired_admin_page_keeps_the_work_or_asks_to_sign_in(): void
    {
        Route::post('/admin/expired', fn () => throw new TokenMismatchException)->middleware('web');

        $this->from('https://evil.example//evil.example')->post('/admin/expired')->assertRedirect(route('admin.login'))->assertSessionMissing('url.intended');
        $this->from(route('admin.courses.create'))->post('/admin/expired')->assertRedirect(route('admin.login'))->assertSessionHasErrors('email')->assertSessionHas('url.intended', route('admin.courses.create'));

        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));
        $this->from(route('admin.courses.create'))->post('/admin/expired', ['title' => 'Typed', 'password' => 'hidden'])
            ->assertRedirect(route('admin.courses.create'))->assertSessionHas('error')->assertSessionHasInput('title', 'Typed');
        $this->assertNull(session()->getOldInput('password'));
    }

    public function test_a_photo_the_server_cannot_store_changes_nothing(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'super_admin', 'is_active' => true]));
        $course = Course::create(['title' => 'Old title', 'slug' => 'old', 'image_path' => 'storage/uploads/courses/old.jpg', 'sort_order' => 1, 'is_active' => true]);
        $disk = Mockery::mock(FilesystemAdapter::class);
        $disk->shouldReceive('putFileAs')->andReturn(false);
        $disk->shouldNotReceive('delete');
        Storage::set('public', $disk);
        $photo = UploadedFile::fake()->image('new.jpg');

        $this->put(route('admin.courses.update', $course), ['title' => 'New title', 'image' => $photo])->assertSessionHasErrors('file');
        $this->put(route('admin.pages.update', ['settings', 'frame']), ['header_name' => 'New name', 'logo' => $photo])->assertSessionHasErrors('file');
        $this->put(route('admin.profile.update'), ['name' => 'New person', 'avatar' => $photo])->assertSessionHasErrors('file');

        $this->assertSame(['Old title', 'storage/uploads/courses/old.jpg'], [$course->refresh()->title, $course->image_path]);
        $this->assertDatabaseEmpty('site_settings');
        $this->assertDatabaseMissing('users', ['name' => 'New person']);
    }

    public function test_a_save_that_fails_halfway_is_undone(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));
        Event::created(fn () => throw new RuntimeException('failed after storing'));

        $this->post(route('admin.events.store'), ['title' => 'Half saved'])->assertSessionHas('error');
        Event::flushEventListeners();

        $this->assertDatabaseEmpty('events');
    }

    public function test_a_failing_activity_log_does_not_undo_the_work(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));
        ActivityLog::creating(fn () => throw new RuntimeException('log is full'));

        $this->post(route('admin.events.store'), ['title' => 'Kept'])->assertSessionHas('success');
        ActivityLog::flushEventListeners();

        $this->assertDatabaseHas('events', ['title' => 'Kept']);
    }

    public function test_attempts_are_counted_outside_of_what_can_be_undone(): void
    {
        $this->get(route('admin.login'))->assertOk();
        $middleware = app('router')->gatherRouteMiddleware(Route::getRoutes()->getByName('admin.profile.password'));
        $throttle = array_key_first(array_filter($middleware, fn (string $name): bool => str_starts_with($name, ThrottleRequests::class)));

        $this->assertNotNull($throttle);
        $this->assertLessThan(array_search(SaveAllOrNothing::class, $middleware, true), $throttle);
    }

    public function test_signing_out_is_confirmed(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));

        $this->followingRedirects()->post(route('admin.logout'))->assertSee('You have signed out.');
    }

    #[DataProvider('failures')]
    public function test_error_pages_are_friendly_and_need_no_database(int $status, string $title): void
    {
        Route::get('/failing', fn () => abort($status, 'secret detail'));
        DB::shouldReceive('connection')->never();

        $this->get('/failing')->assertStatus($status)->assertSee([$title, 'Go to the homepage'])->assertDontSee('secret detail');
    }

    /**
     * @return array<string, array{int, string}>
     */
    public static function failures(): array
    {
        return [
            'forbidden' => [403, 'You can’t open this page'],
            'too large' => [413, 'Those files are too large'],
            'expired' => [419, 'This page was open too long'],
            'too many' => [429, 'Too many tries'],
            'server' => [500, 'Something went wrong'],
            'maintenance' => [503, 'We’ll be right back'],
        ];
    }

    public function test_missing_pages_differ_for_visitors_and_admins(): void
    {
        $this->get('/no-such-page')->assertNotFound()->assertSee('Contact')->assertDontSee('Go to the dashboard');

        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));
        $this->get(route('admin.courses.edit', 999))->assertNotFound()->assertSee(['This isn’t here any more', 'Go to the dashboard']);
        $this->get(route('admin.users.index'))->assertForbidden()->assertSee('ask a super admin');
    }
}
