<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\PhotoStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    private const array MESSAGES = [
        'email.unique' => 'Another admin already uses this email.',
        'password.confirmed' => 'The two passwords do not match.',
    ];

    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::orderByRaw("role = 'super_admin' desc")->orderBy('name')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User(['role' => 'content_manager', 'is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            ...$this->rules(new User),
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ], self::MESSAGES);

        $user = User::create([...$data, 'is_active' => $request->boolean('is_active')]);
        ActivityLogger::log('created_user', $user, "Added admin: {$user->email}");

        return redirect()->route('admin.users.index')->with('success', "{$user->name} can now sign in with the password you chose.");
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        // Your own password is changed on the profile page, which asks for the current one.
        $data = $request->validate([
            ...$this->rules($user),
            'password' => $user->is($request->user()) ? ['prohibited'] : ['nullable', 'string', 'confirmed', Password::defaults()],
        ], self::MESSAGES);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update([...$data, 'is_active' => $user->role === 'super_admin' || $request->boolean('is_active')]);
        ActivityLogger::log('updated_user', $user, "Updated admin: {$user->email}".(isset($data['password']) ? ' (new password)' : ''));

        return redirect()->route('admin.users.index')->with('success', "{$user->name} saved.");
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        abort_if($user->role === 'super_admin', 403);

        $isActive = (bool) $request->validate(['is_active' => ['required', 'boolean']])['is_active'];
        $user->update(['is_active' => $isActive]);
        ActivityLogger::log('updated_user', $user, ($isActive ? 'Turned on admin: ' : 'Turned off admin: ').$user->email);

        return redirect()->route('admin.users.index')->with('success', $isActive ? "{$user->name} can sign in again." : "{$user->name} can no longer sign in.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403);

        $user->delete();
        PhotoStorage::delete($user->avatar_path);
        ActivityLogger::log('deleted_user', null, "Deleted admin: {$user->email}");

        return redirect()->route('admin.users.index')->with('success', "{$user->name} deleted.");
    }

    /**
     * A super admin keeps that role, and nobody can be given it here.
     *
     * @return array<string, list<mixed>>
     */
    private function rules(User $user): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user)],
            'role' => ['required', Rule::in($user->role === 'super_admin' ? ['super_admin'] : ['content_manager', 'inquiry_officer'])],
        ];
    }
}
