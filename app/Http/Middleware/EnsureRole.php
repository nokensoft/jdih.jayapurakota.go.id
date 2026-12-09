<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Batasi route untuk peran tertentu: ->middleware('role:admin') */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (! $user || ! in_array($user->role->value, $roles, true)) {
            abort(403, 'Halaman ini hanya untuk '.implode(' / ', $roles).'.');
        }

        return $next($request);
    }
}
