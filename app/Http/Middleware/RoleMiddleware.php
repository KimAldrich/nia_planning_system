<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        // If not logged in, or role doesn't match, kick them out to their own dashboard
        if (!Auth::check() || Auth::user()->role !== $role) {
            if (Auth::check()) {
                return redirect('/dashboard')->with('error', 'You do not have permission to access that team\'s dashboard.');
            }
            return redirect('/login');
        }

        return $next($request);
    }
}