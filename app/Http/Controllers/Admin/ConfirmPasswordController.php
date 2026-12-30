<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Asks for the password again before admin accounts can be seen or changed.
 */
class ConfirmPasswordController extends Controller
{
    public function show(): View
    {
        return view('admin.auth.confirm-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['password' => ['required', 'string', 'max:200']]);

        if (! Hash::check($data['password'], $request->user()->password)) {
            ActivityLogger::log('login_blocked', $request->user(), 'Wrong password entered when asked to confirm it');

            return redirect()->route('admin.password.confirm')->with('error', 'That is not your password. Please try again.');
        }

        $request->session()->passwordConfirmed();

        return redirect()->intended(route('admin.users.index'));
    }
}
