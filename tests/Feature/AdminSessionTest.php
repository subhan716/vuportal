<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class AdminSessionTest extends TestCase
{
    use RefreshDatabase;

    private const string PASSWORD = 'correct-horse-42';

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->freezeSecond();
        $this->admin = User::factory()->create(['password' => self::PASSWORD, 'role' => 'super_admin', 'is_active' => true]);
        $this->signIn();
    }

    public function test_half_an_hour_without_activity_signs_out(): void
    {
        $this->travel(29)->minutes();
        $this->get(route('admin.profile.edit'))->assertOk();
        $this->travel(29)->minutes();
        $this->get(route('admin.profile.edit'))->assertOk();

        $this->travel(30)->minutes();
        $this->get(route('admin.profile.edit'))->assertRedirect(route('admin.login'))->assertSessionHasErrors(['email' => 'You were signed out after 30 minutes without activity. Please sign in again.']);
        $this->assertGuest();
        $this->assertSame('Signed out automatically after 30 minutes without activity', ActivityLog::where('user_id', $this->admin->id)->latest('id')->first()->description);

        $this->signIn()->assertRedirect(route('admin.profile.edit'));
    }

    public function test_the_automatic_inquiry_check_is_not_activity_but_typing_is(): void
    {
        $this->travel(20)->minutes();
        $this->getJson(route('admin.inquiries.check'))->assertOk();
        $this->post(route('admin.still-here'))->assertNoContent();

        $this->travel(20)->minutes();
        $this->getJson(route('admin.inquiries.check'))->assertOk();

        $this->travel(10)->minutes();
        $this->getJson(route('admin.inquiries.check'))->assertUnauthorized();
        $this->assertGuest();
    }

    public function test_ten_hours_after_signing_in_everyone_signs_in_again(): void
    {
        foreach (range(1, 29) as $visit) {
            $this->travel(20)->minutes();
            $this->get(route('admin.profile.edit'))->assertOk();
        }

        $this->travel(20)->minutes();
        $this->get(route('admin.profile.edit'))->assertRedirect(route('admin.login'))->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_nothing_is_saved_once_the_time_is_up(): void
    {
        $this->travel(31)->minutes();
        $this->from(route('admin.profile.edit'))->put(route('admin.profile.update'), ['name' => 'Changed'])->assertRedirect(route('admin.login'));

        $this->assertNotSame('Changed', $this->admin->fresh()->name);
        $this->signIn()->assertRedirect(route('admin.profile.edit'));
    }

    public function test_the_page_can_sign_out_with_the_reason(): void
    {
        $this->post(route('admin.logout'), ['reason' => 'idle'])->assertRedirect(route('admin.login'));

        $this->get(route('admin.login'))->assertOk()->assertSee('signed out after 30 minutes without activity');
        $this->assertGuest();
    }

    public function test_admin_accounts_need_the_password_again(): void
    {
        $other = User::factory()->create(['role' => 'content_manager', 'is_active' => true]);
        $this->get(route('admin.users.edit', $other))->assertRedirect(route('admin.password.confirm'));
        $this->get(route('admin.password.confirm'))->assertOk()->assertSee('Enter your password to continue');

        $this->post(route('admin.password.confirm.store'), ['password' => 'wrong'])->assertRedirect(route('admin.password.confirm'))->assertSessionHas('error');
        $this->get(route('admin.users.index'))->assertRedirect(route('admin.password.confirm'));
        $this->get(route('admin.users.edit', $other));
        $this->post(route('admin.password.confirm.store'), ['password' => self::PASSWORD])->assertRedirect(route('admin.users.edit', $other));
        $this->get(route('admin.users.index'))->assertOk();

        $this->travel(16)->minutes();
        $this->get(route('admin.users.index'))->assertRedirect(route('admin.password.confirm'));
        $this->patch(route('admin.users.status', $other), ['is_active' => '1'])->assertRedirect(route('admin.users.index'));
    }

    public function test_no_account_changes_without_the_password(): void
    {
        $other = User::factory()->create(['role' => 'content_manager', 'is_active' => true]);
        $account = ['name' => 'Intruder', 'email' => 'intruder@example.com', 'role' => 'content_manager', 'password' => self::PASSWORD, 'password_confirmation' => self::PASSWORD];

        $this->post(route('admin.users.store'), $account)->assertRedirect(route('admin.password.confirm'));
        $this->put(route('admin.users.update', $other), $account)->assertRedirect(route('admin.password.confirm'));
        $this->patch(route('admin.users.status', $other), ['is_active' => '0'])->assertRedirect(route('admin.password.confirm'));
        $this->delete(route('admin.users.destroy', $other))->assertRedirect(route('admin.password.confirm'));

        $this->assertDatabaseMissing('users', ['email' => 'intruder@example.com']);
        $this->assertTrue($other->fresh()->is_active);
    }

    public function test_guessing_the_password_again_is_limited(): void
    {
        foreach (range(1, 6) as $attempt) {
            $this->post(route('admin.password.confirm.store'), ['password' => 'wrong']);
        }

        $this->post(route('admin.password.confirm.store'), ['password' => self::PASSWORD]);
        $this->get(route('admin.users.index'))->assertRedirect(route('admin.password.confirm'));
    }

    private function signIn(): TestResponse
    {
        return $this->post(route('admin.login.submit'), ['email' => $this->admin->email, 'password' => self::PASSWORD]);
    }
}
