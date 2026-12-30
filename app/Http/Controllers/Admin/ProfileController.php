<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\LimitAdminSession;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\PhotoStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    private const AVATAR_FOLDER = 'uploads/avatars';

    public function edit(Request $request): View
    {
        return view('admin.profile.edit', [
            'user' => $request->user(),
            'devices' => $this->devices($request),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'avatar.*' => 'Choose a JPG, PNG or WebP photo up to 3 MB.',
        ]);

        $user = $request->user();
        $payload = ['name' => $data['name']];

        if ($request->hasFile('avatar')) {
            $payload['avatar_path'] = PhotoStorage::store($request->file('avatar'), 'avatars');
            $this->deleteAvatarFile($user);
        }

        $user->update($payload);
        ActivityLogger::log('updated_profile', $user, 'Updated own admin profile');

        return redirect()->route('admin.profile.edit')->with('success', 'Your profile was saved.');
    }

    public function destroyAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();
        $this->deleteAvatarFile($user);
        $user->update(['avatar_path' => null]);
        ActivityLogger::log('updated_profile', $user, 'Removed own profile photo');

        return redirect()->route('admin.profile.edit')->with('success', 'Your photo was removed.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'confirmed', 'different:current_password', Password::defaults()],
        ], [
            'current_password.current_password' => 'This is not your current password.',
            'password.confirmed' => 'The two new passwords do not match.',
            'password.different' => 'Choose a password that is different from your current one.',
        ]);

        $user = $request->user();
        $user->update(['password' => $data['password']]);
        $this->endOtherSessions($request);
        ActivityLogger::log('changed_password', $user, 'Changed own password');

        return redirect()->route('admin.profile.edit')->with('success', 'Your password was changed. Your other devices have been signed out.');
    }

    public function signOutOtherDevices(Request $request): RedirectResponse
    {
        $this->endOtherSessions($request);
        ActivityLogger::log('signed_out_devices', $request->user(), 'Signed out own other devices');

        return redirect()->route('admin.profile.edit')->with('success', 'Your other devices have been signed out.');
    }

    /**
     * Devices signed in to this account, this one first. Null when sessions are not kept in the database.
     *
     * @return ?list<array{name: string, ip: ?string, seen: Carbon, current: bool}>
     */
    private function devices(Request $request): ?array
    {
        if (config('session.driver') !== 'database') {
            return null;
        }

        return DB::table(config('session.table'))
            ->where('user_id', $request->user()->id)
            ->where('last_activity', '>=', now()->subMinutes(LimitAdminSession::IDLE_MINUTES)->timestamp)
            ->orderByDesc('last_activity')
            ->get()
            ->map(fn (object $session): array => [
                'name' => $this->deviceName((string) $session->user_agent),
                'ip' => $session->ip_address,
                'seen' => Carbon::createFromTimestamp($session->last_activity),
                'current' => $session->id === $request->session()->getId(),
            ])
            ->sortByDesc('current')
            ->values()
            ->all();
    }

    private function deviceName(string $userAgent): string
    {
        $firstMatch = fn (array $names): ?string => collect($names)->first(fn (string $name, string $token): bool => str_contains($userAgent, $token));

        $browser = $firstMatch(['Edg' => 'Edge', 'OPR/' => 'Opera', 'Firefox/' => 'Firefox', 'FxiOS' => 'Firefox', 'Chrome/' => 'Chrome', 'CriOS' => 'Chrome', 'Safari/' => 'Safari']);
        $system = $firstMatch(['iPhone' => 'iPhone', 'iPad' => 'iPad', 'Android' => 'Android', 'Windows' => 'Windows', 'Macintosh' => 'Mac', 'Linux' => 'Linux']);

        return implode(' on ', array_filter([$browser, $system])) ?: 'Unknown device';
    }

    private function endOtherSessions(Request $request): void
    {
        if (config('session.driver') === 'database') {
            DB::table(config('session.table'))
                ->where('user_id', $request->user()->id)
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }
    }

    private function deleteAvatarFile(User $user): void
    {
        $path = Str::after((string) $user->avatar_path, 'storage/');

        if (str_starts_with($path, self::AVATAR_FOLDER.'/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
