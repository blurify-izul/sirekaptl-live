<?php

namespace App\Http\Middleware;

use Closure;

class RequireAdmin
{
    public function handle($request, Closure $next)
    {
        $user = $request->user();
        abort_unless($user && (int) $user->user_level === 1, 403);

        return $next($request);
    }
}
