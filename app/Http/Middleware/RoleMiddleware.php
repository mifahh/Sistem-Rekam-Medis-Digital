<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, \Closure $next, ...$roles)
    {
        $user = $request->user();

        if ($user && in_array($user->user_role, $roles)) {
            return $next($request);
        }

        abort(403, 'Unauthorized action.');
    }
}
