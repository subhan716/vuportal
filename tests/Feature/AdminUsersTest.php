<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUsersTest extends TestCase
{
    use RefreshDatabase;

    private const string PASSWORD = 'correct-horse-42';

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->admin = User::factory()->create(['name' => 'Head', 'role' => 'super_admin', 'is_active' => true]);
        $this->actingAs($this->admin)->withSession(['auth.password_confirmed_at' => now()->timestamp]);
    }

    public function test_an_admin_can_be_added_and_changed(): void
    {
        $data = ['name' => 'New Person', 'email' => 'new@example.com', 'role' => 'inquiry_officer', 'password' => self::PASSWORD, 'password_confirmation' => self::PASSWORD, 'is_active' => '1'];
        $this->get(route('admin.users.create'))->assertOk()->assertSee(['Content manager', 'Reads and answers the messages']);
        $this->post(route('admin.users.store'), [...$data, 'password_confirmation' => 'other'])->assertSessionHasErrors('password');
        $this->post(route('admin.users.store'), [...$data, 'role' => 'super_admin'])->assertSessionHasErrors('role');
        $this->post(route('admin.users.store'), $data)->assertSessionHasNoErrors()->assertRedirect(route('admin.users.index'));

        $user = User::where('email', 'new@example.com')->sole();
        $this->assertTrue(Hash::check(self::PASSWORD, $user->password));
        $this->get(route('admin.users.index'))->assertOk()->assertSee(['New Person', 'Inquiry officer', 'Never']);

        $this->put(route('admin.users.update', $user), ['name' => 'Renamed', 'email' => 'new@example.com', 'role' => 'content_manager', 'password' => '', 'is_active' => '1'])->assertSessionHasNoErrors();
        $user->refresh();
        $this->assertSame(['Renamed', 'content_manager', true], [$user->name, $user->role, $user->is_active]);
        $this->assertTrue(Hash::check(self::PASSWORD, $user->password));
    }

    public function test_an_account_can_be_turned_off_and_deleted(): void
    {
        $user = User::factory()->create(['role' => 'content_manager', 'is_active' => true]);

        $this->patch(route('admin.users.status', $user), ['is_active' => '0'])->assertRedirect();
        $this->assertFalse($user->fresh()->is_active);
        $this->actingAs($user->fresh())->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        $this->actingAs($this->admin)->withSession(['auth.password_confirmed_at' => now()->timestamp])->delete(route('admin.users.destroy', $user))->assertRedirect();
        $this->assertModelMissing($user);
    }

    public function test_super_admins_cannot_lock_themselves_out_or_skip_the_password_check(): void
    {
        $this->patch(route('admin.users.status', $this->admin), ['is_active' => '0'])->assertForbidden();
        $this->delete(route('admin.users.destroy', $this->admin))->assertForbidden();

        $data = ['name' => 'Head', 'email' => $this->admin->email, 'role' => 'super_admin'];
        $this->get(route('admin.users.edit', $this->admin))->assertOk()->assertDontSee('name="password"', false);
        $this->put(route('admin.users.update', $this->admin), [...$data, 'password' => self::PASSWORD, 'password_confirmation' => self::PASSWORD])->assertSessionHasErrors('password');
        $this->put(route('admin.users.update', $this->admin), [...$data, 'role' => 'content_manager'])->assertSessionHasErrors('role');
        $this->put(route('admin.users.update', $this->admin), $data)->assertSessionHasNoErrors();
        $this->assertTrue($this->admin->fresh()->is_active);
    }

    public function test_other_roles_cannot_open_these_pages(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));

        $this->get(route('admin.users.index'))->assertForbidden();
        $this->patch(route('admin.users.status', $this->admin), ['is_active' => '0'])->assertForbidden();
        $this->get(route('admin.activity-logs.index'))->assertForbidden();
    }
}
