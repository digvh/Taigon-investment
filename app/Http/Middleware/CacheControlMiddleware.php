<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CacheControlMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Only cache for 5 minutes on dynamic pages
        $response->header('Cache-Control', 'public, max-age=300');

        return $response;
    }
}