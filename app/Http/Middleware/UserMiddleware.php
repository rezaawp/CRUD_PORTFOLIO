<?php

namespace App\Http\Middleware;

use Closure;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next, ...$roles)
    {
        // Pre-Middleware Action
        if (!auth()->check()) {
            return response('Unauthorized.', 401);
        }

        $userPosition = auth()->user()->position;
        
        foreach ($roles as $role) {
            if ($userPosition == $role) {
                return $response = $next($request);
            }
        }

        // Post-Middleware Action
        return response('Forbidden', 403);
    }
}
