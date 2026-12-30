<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\LimitAdminSession;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Once the seeded password of every new installation. It is public in the project's history, so it never signs in.
     */
    public const PUBLISHED_PASSWORD = 'Admin@12345';

    private const LOCKOUT_SECONDS = 900;

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'max:150'],
            'password' => ['required', 'string', 'max:200'],
        ]);

        $limits = [
            'login:'.sha1(Str::lower($credentials['email']).'|'.$request->ip()) => 5,
            'login-ip:'.$request->ip() => 20,
        ];
        $this->ensureNotLocked($limits);

        if (! Auth::validate([...$credentials, 'is_active' => true])) {
            $this->recordFailure($limits, $credentials['email']);

            throw ValidationException::withMessages(['email' => 'The email or password is incorrect.']);
        }

        if ($credentials['password'] === self::PUBLISHED_PASSWORD) {
            throw ValidationException::withMessages([
                'email' => 'This default password is public and no longer works. Set a new one on the server with: php artisan admin:password',
            ]);
        }

        Auth::attempt([...$credentials, 'is_active' => true]);
        RateLimiter::clear(array_key_first($limits));
        $request->session()->regenerate();
        LimitAdminSession::start($request);

        $user = $request->user();
        $user->update(['last_login_at' => now()]);
        ActivityLogger::log('login', $user, 'Admin logged in');

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * The page reports that someone is typing or clicking, which the server can't see by itself.
     */
    public function stillHere(): Response
    {
        return response()->noContent();
    }

    public function logout(Request $request): RedirectResponse
    {
        $reason = $request->input('reason');

        if (in_array($reason, ['idle', 'max'], true)) {
            LimitAdminSession::end($request, $reason);

            return redirect()->route('admin.login')->withErrors(['email' => LimitAdminSession::message($reason)]);
        }

        ActivityLogger::log('logout', Auth::user(), 'Admin logged out');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'You have signed out.');
    }

    /**
     * @param  array<string, int>  $limits  Failed attempts allowed, by limiter key.
     */
    private function ensureNotLocked(array $limits): void
    {
        foreach ($limits as $key => $attempts) {
            if (RateLimiter::tooManyAttempts($key, $attempts)) {
                $minutes = (int) ceil(RateLimiter::availableIn($key) / 60);

                throw ValidationException::withMessages([
                    'email' => 'Too many failed attempts. Try again in '.$minutes.' '.Str::plural('minute', $minutes).'.',
                ]);
            }
        }
    }

    /**
     * @param  array<string, int>  $limits
     */
    private function recordFailure(array $limits, string $email): void
    {
        foreach ($limits as $key => $attempts) {
            if (RateLimiter::hit($key, self::LOCKOUT_SECONDS) === $attempts) {
                ActivityLogger::log('login_blocked', null, "Sign-in paused for 15 minutes after {$attempts} failed attempts (last tried: {$email})");
            }
        }
    }
}
