<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Admin management of accounts.
 */
class UserController extends Controller
{
    public function index()
    {
        return view('admin-users', [
            'users' => $this->pages(User::withCount(['reviews', 'songRatings', 'albumLists'])->orderBy('name')->orderBy('id'), 50),
        ]);
    }

    public function create()
    {
        return view('user-form', ['user' => new User]);
    }

    public function store(Request $request)
    {
        $this->save($request, new User);

        return redirect('/admin/users')->with('status', 'User added.');
    }

    public function edit(User $user)
    {
        return view('user-form', ['user' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $this->save($request, $user);

        return redirect('/admin/users')->with('status', 'User saved.');
    }

    private function save(Request $request, User $user): void
    {
        $request->merge(['username' => User::cleanUsername($request->input('username'))]);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => User::usernameRules($user),
            'bio' => 'nullable|string|max:500',
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user)],
            'password' => [$user->exists ? 'nullable' : 'required', 'string', Password::defaults()],
            'is_admin' => 'nullable|boolean',
            'disabled' => 'nullable|boolean',
            ...User::IMAGE_RULES,
        ], ['username.regex' => 'Use only letters, numbers and underscores in the username.']);

        $user->fill(Arr::only($validated, ['name', 'username', 'bio', 'email']));

        // An empty password box means "keep the current one".
        if (filled($validated['password'] ?? null)) {
            $user->password = $validated['password'];
        }

        // Admins cannot lock themselves out, so one active admin always remains.
        if (! $user->is($request->user())) {
            $user->forceFill([
                'is_admin' => $request->boolean('is_admin'),
                'disabled_at' => $request->boolean('disabled') ? ($user->disabled_at ?? now()) : null,
            ]);
        }

        $user->saveImageFrom($request);
    }
}
