<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'correct-horse-42';

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
        $this->admin = User::factory()->create(['password' => self::PASSWORD, 'role' => 'content_manager', 'is_active' => true]);
        $this->actingAs($this->admin);
    }

    public function test_the_name_and_photo_are_saved_and_the_old_photo_is_deleted(): void
    {
        $this->put(route('admin.profile.update'), ['name' => 'New Name', 'avatar' => UploadedFile::fake()->image('a.jpg', 300, 300)])->assertRedirect(route('admin.profile.edit'));
        $first = $this->admin->fresh()->avatar_path;
        $this->assertSame('New Name', $this->admin->fresh()->name);
        Storage::disk('public')->assertExists(substr($first, 8));

        $this->put(route('admin.profile.update'), ['name' => 'New Name', 'avatar' => UploadedFile::fake()->image('b.png', 300, 300)])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing(substr($first, 8));

        $second = $this->admin->fresh()->avatar_path;
        $this->get(route('admin.profile.edit'))->assertOk()->assertSee('Change photo');
        $this->delete(route('admin.profile.avatar.destroy'))->assertRedirect();
        $this->assertNull($this->admin->fresh()->avatar_path);
        Storage::disk('public')->assertMissing(substr($second, 8));
    }

    public function test_files_that_are_not_photos_are_refused(): void
    {
        $this->put(route('admin.profile.update'), ['name' => 'Name', 'avatar' => UploadedFile::fake()->create('shell.php', 5, 'text/php')])->assertSessionHasErrors('avatar');
        $this->put(route('admin.profile.update'), ['name' => 'Name', 'avatar' => UploadedFile::fake()->create('big.jpg', 4000, 'image/jpeg')])->assertSessionHasErrors('avatar');
        $this->assertNull($this->admin->fresh()->avatar_path);
    }

    public function test_the_profile_form_cannot_change_the_role_or_password(): void
    {
        $this->put(route('admin.profile.update'), ['name' => 'Name', 'role' => 'super_admin', 'email' => 'x@example.com', 'password' => 'another-pass-99']);

        $admin = $this->admin->fresh();
        $this->assertSame('content_manager', $admin->role);
        $this->assertSame($this->admin->email, $admin->email);
        $this->assertTrue(Hash::check(self::PASSWORD, $admin->password));
    }

    public function test_the_password_needs_the_current_one_and_must_be_strong(): void
    {
        foreach ([['wrong', 'another-pass-99', 'another-pass-99'], [self::PASSWORD, 'short1', 'short1'], [self::PASSWORD, 'another-pass-99', 'different-99'], [self::PASSWORD, self::PASSWORD, self::PASSWORD]] as [$current, $new, $repeat]) {
            $this->changePassword($current, $new, $repeat)->assertSessionHasErrorsIn('password');
        }

        $this->assertTrue(Hash::check(self::PASSWORD, $this->admin->fresh()->password));
    }

    public function test_changing_the_password_keeps_this_device_and_ends_the_others(): void
    {
        config(['session.driver' => 'database']);
        $this->addSession('phone', $this->admin->id);
        $this->addSession('someone-else', User::factory()->create()->id);
        $this->get(route('admin.profile.edit'))->assertOk()->assertSee('Safari on iPhone');

        $this->changePassword(self::PASSWORD, 'another-pass-99', 'another-pass-99')->assertRedirect(route('admin.profile.edit'))->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('another-pass-99', $this->admin->fresh()->password));
        $this->assertDatabaseMissing('sessions', ['id' => 'phone']);
        $this->assertDatabaseHas('sessions', ['id' => 'someone-else']);
        $this->get(route('admin.profile.edit'))->assertOk();
    }

    public function test_other_devices_can_be_signed_out(): void
    {
        config(['session.driver' => 'database']);
        $this->addSession('phone', $this->admin->id);

        $this->delete(route('admin.profile.devices.destroy'))->assertRedirect(route('admin.profile.edit'));

        $this->assertDatabaseMissing('sessions', ['id' => 'phone']);
    }

    private function changePassword(string $current, string $new, string $repeat): TestResponse
    {
        return $this->from(route('admin.profile.edit'))->put(route('admin.profile.password'), ['current_password' => $current, 'password' => $new, 'password_confirmation' => $repeat]);
    }

    private function addSession(string $id, int $userId): void
    {
        DB::table('sessions')->insert(['id' => $id, 'user_id' => $userId, 'ip_address' => '203.0.113.7', 'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) Version/18.0 Mobile/15E148 Safari/604.1', 'payload' => '', 'last_activity' => now()->timestamp]);
    }
}
