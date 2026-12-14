<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(Request $request): View
    {
        $roles = UserRole::registrable();
        // Tautan landing bisa memilih peran lebih dulu: /daftar?peran=provider|buyer.
        $peran = UserRole::tryFrom((string) $request->query('peran'));

        return view('auth.register', [
            'roles' => $roles,
            'selectedRole' => in_array($peran, $roles, true) ? $peran->value : null,
        ]);
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = new User($request->safe()->only(['name', 'email', 'password', 'phone', 'location']));
        $user->role = UserRole::from($request->validated('role'));
        $user->status = UserStatus::Active;
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($user->dashboardRoute());
    }
}
