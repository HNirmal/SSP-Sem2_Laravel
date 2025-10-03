<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();
        if (!$user || ($user->roles !== 'admin' && (!is_array($user->roles) || !in_array('admin', (array)$user->roles)))) {
            abort(403, 'Unauthorized');
        }
        return $next($request);
    }
}
