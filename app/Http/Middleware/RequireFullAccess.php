<?php

namespace App\Http\Middleware;

use Closure;

class RequireFullAccess
{
    public function handle($request, Closure $next)
    {
        $user = $request->user();
        abort_unless($user && $user->access_type === 'full', 403);

        return $next($request);
    }
}
