<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Allow the request only if the logged-in user's role is in the allowed list.
     * Usage: ->middleware('role:head') or ->middleware('role:student,head,admin')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        /** @var \App\Models\User|null $user */
        $user = $request->user();

        if (!$user || !in_array($user->role, $roles, true)) {
            abort(403, 'Unauthorized access. This area is restricted to: ' . implode(', ', $roles));
        }

        return $next($request);
    }
}