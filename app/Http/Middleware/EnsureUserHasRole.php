<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi route untuk peran tertentu. Pemakaian: ->middleware('role:provider')
 * atau 'role:buyer,admin'. Dipasang setelah middleware 'auth'.
 */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        abort_unless($user && in_array($user->role->value, $roles, true), 403, 'Halaman ini bukan untuk peran akunmu.');

        return $next($request);
    }
}
