<?php

namespace App\Http\Middleware;

use App\Services\ActivityLogger;
use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Signs an admin out after a while without activity, and some hours after signing in no matter what.
 */
class LimitAdminSession
{
    public const int IDLE_MINUTES = 30;

    public const int MAX_HOURS = 10;

    private const string STARTED = 'admin.signed_in_at';

    private const string LAST_ACTIVE = 'admin.last_active_at';

    public function handle(Request $request, Closure $next): Response
    {
        $session = $request->session();

        // Someone who signed in before these limits existed starts counting now.
        if (! $session->has(self::STARTED)) {
            self::start($request);
        }

        $reason = match (true) {
            self::secondsLeft($request) <= 0 => 'max',
            now()->timestamp - $session->get(self::LAST_ACTIVE, 0) >= self::IDLE_MINUTES * 60 => 'idle',
            default => null,
        };

        if ($reason !== null) {
            self::end($request, $reason);

            if ($request->expectsJson() || ! $request->isMethodSafe()) {
                throw new AuthenticationException(redirectTo: route('admin.login'));
            }

            return redirect()->guest(route('admin.login'))->withErrors(['email' => self::message($reason)]);
        }

        // The page looks for new inquiries by itself, which says nothing about whether someone is there.
        if (! $request->routeIs('admin.inquiries.check')) {
            $session->put(self::LAST_ACTIVE, now()->timestamp);
        }

        return $next($request);
    }

    public static function start(Request $request): void
    {
        $request->session()->put([self::STARTED => now()->timestamp, self::LAST_ACTIVE => now()->timestamp]);
    }

    /**
     * Seconds until the admin has to sign in again, however active they are.
     */
    public static function secondsLeft(Request $request): int
    {
        return $request->session()->get(self::STARTED, now()->timestamp) + self::MAX_HOURS * 3600 - now()->timestamp;
    }

    public static function end(Request $request, string $reason): void
    {
        ActivityLogger::log('logout', Auth::user(), $reason === 'max' ? 'Signed out automatically after '.self::MAX_HOURS.' hours' : 'Signed out automatically after '.self::IDLE_MINUTES.' minutes without activity');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    public static function message(string $reason): string
    {
        return $reason === 'max'
            ? 'You were signed out because '.self::MAX_HOURS.' hours have passed since you signed in. Please sign in again.'
            : 'You were signed out after '.self::IDLE_MINUTES.' minutes without activity. Please sign in again.';
    }
}
