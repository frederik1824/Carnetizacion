<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        $user = Auth::user();

        // If user is admin, allow everything
        if ($user->role === 'admin') {
            return $next($request);
        }

        // If no specific roles required, or user has one of the required roles
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // If not authorized
        abort(403, 'No tiene permiso para acceder a esta sección.');
    }
}
