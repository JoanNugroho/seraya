<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $perPeran = User::query()->selectRaw('role, count(*) as jumlah')->groupBy('role')->pluck('jumlah', 'role');

        return view('admin.dashboard', [
            'jumlahPerPeran' => collect(UserRole::cases())->mapWithKeys(
                fn (UserRole $role) => [$role->label() => (int) ($perPeran[$role->value] ?? 0)]
            ),
        ]);
    }
}
