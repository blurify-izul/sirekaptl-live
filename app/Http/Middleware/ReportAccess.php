<?php

namespace App\Http\Middleware;

use Closure;

class ReportAccess
{
    public function handle($request, Closure $next)
    {
        $uri = $request->route()->uri();
        if ((int) $request->user()->user_level === 2) {
            abort_unless(in_array($uri, ['report/inquiry', 'report/inquiry-display', 'report/inquiry-get-data'], true)
                || in_array(explode('/', $uri)[0], [
                'report-rekap-rekomendasi', 'report-rekap-status-dashboard',
            ], true), 403);
        }
        return $next($request);
    }
}
