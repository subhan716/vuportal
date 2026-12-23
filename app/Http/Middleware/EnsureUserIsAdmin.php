<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();

        if (! $user || ! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->withErrors(['email' => 'Please sign in with an active admin account.']);
        }

        if (! empty($roles) && ! in_array($user->role, $roles, true) && $user->role !== 'super_admin') {
            abort(403, 'You do not have permission to access this section.');
        }

        return $next($request);
    }
}
