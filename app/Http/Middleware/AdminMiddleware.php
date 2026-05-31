<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     * Grants access if the authenticated user has any admin-level role.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        $user = $request->user();
        
        $hasRole = in_array($user->role, ['super_admin', 'admin', 'editor']) 
                || $user->hasAnyRole(['super_admin', 'admin', 'editor']);

        if (! $hasRole) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        return $next($request);
    }
}
