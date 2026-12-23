<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\AuthController;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class AdminSignInTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'correct-horse-42';

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_an_active_admin_signs_in_and_out(): void
    {
        $admin = $this->admin();

        $this->signIn($admin->email, self::PASSWORD)->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->assertNotNull($admin->fresh()->last_login_at);

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_wrong_unknown_and_deactivated_accounts_get_the_same_answer(): void
    {
        $admin = $this->admin();
        $inactive = $this->admin(['is_active' => false]);

        foreach ([[$admin->email, 'wrong'], ['nobody@example.com', 'wrong'], [$inactive->email, self::PASSWORD]] as [$email, $password]) {
            $this->signIn($email, $password)->assertSessionHasErrors(['email' => 'The email or password is incorrect.']);
            $this->assertGuest();
        }
    }

    public function test_five_failures_pause_sign_in_even_with_the_right_password(): void
    {
        $admin = $this->admin();

        foreach (range(1, 5) as $attempt) {
            $this->signIn($admin->email, 'wrong');
        }

        $this->signIn($admin->email, self::PASSWORD)->assertSessionHasErrors(['email' => 'Too many failed attempts. Try again in 15 minutes.']);
        $this->assertGuest();
        $this->assertSame(1, ActivityLog::where('action', 'login_blocked')->count());

        $this->travel(16)->minutes();
        $this->signIn($admin->email, self::PASSWORD)->assertRedirect(route('admin.dashboard'));
    }

    public function test_one_address_cannot_try_many_accounts(): void
    {
        $admin = $this->admin();

        foreach (range(1, 20) as $attempt) {
            $this->signIn("guess{$attempt}@example.com", 'wrong');
        }

        $this->signIn($admin->email, self::PASSWORD)->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_the_published_default_password_never_signs_in(): void
    {
        $admin = $this->admin(['password' => AuthController::PUBLISHED_PASSWORD]);

        $this->signIn($admin->email, AuthController::PUBLISHED_PASSWORD)->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_changing_the_password_signs_out_other_sessions(): void
    {
        $admin = $this->admin();
        $this->signIn($admin->email, self::PASSWORD);
        $this->get(route('admin.dashboard'))->assertOk();

        $this->artisan('admin:password', ['email' => $admin->email])
            ->expectsQuestion('New password', 'a-new-password-77')
            ->expectsQuestion('Type it again', 'a-new-password-77')
            ->assertSuccessful();

        $this->assertTrue(Hash::check('a-new-password-77', $admin->fresh()->password));
        $this->app['auth']->forgetGuards();
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_weak_passwords_are_refused(): void
    {
        $admin = $this->admin();

        $this->artisan('admin:password', ['email' => $admin->email])
            ->expectsQuestion('New password', 'short1')
            ->expectsQuestion('Type it again', 'short1')
            ->expectsQuestion('New password', 'long-enough-123')
            ->expectsQuestion('Type it again', 'does-not-match-123')
            ->expectsQuestion('New password', null)
            ->expectsQuestion('Type it again', null)
            ->expectsOutputToContain('NOT changed')
            ->assertFailed();

        $this->assertTrue(Hash::check(self::PASSWORD, $admin->fresh()->password));
    }

    public function test_production_uses_https_only(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->get('http://localhost/admin/login')->assertStatus(301)->assertRedirect('https://localhost/admin/login');

        $response = $this->get('https://localhost/admin/login')->assertOk()
            ->assertHeader('Strict-Transport-Security')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));

        $session = $response->getCookie(config('session.cookie'), false);
        $this->assertTrue($session->isSecure());
        $this->assertTrue($session->isHttpOnly());
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function admin(array $attributes = []): User
    {
        return User::factory()->create(['password' => self::PASSWORD, 'role' => 'super_admin', 'is_active' => true, ...$attributes]);
    }

    private function signIn(string $email, string $password): TestResponse
    {
        return $this->from(route('admin.login'))->post(route('admin.login.submit'), ['email' => $email, 'password' => $password]);
    }
}
