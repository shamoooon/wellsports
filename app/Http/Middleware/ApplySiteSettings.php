<?php

namespace App\Http\Middleware;

use App\Support\Settings;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Layers settings saved in the admin panel over config('wellsports.*') so
 * every frontend view reflects them without further changes.
 */
class ApplySiteSettings
{
    public function handle(Request $request, Closure $next): Response
    {
        Settings::apply();

        return $next($request);
    }
}
