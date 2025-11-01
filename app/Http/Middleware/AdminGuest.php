<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminGuest
{
    public function handle(Request $request, Closure $next)
    {
        // If logged in but not admin, log out
        if (auth()->check() && !in_array(auth()->user()->role, ['super-admin', 'manager'])) {
            Auth::logout();
        }
        return $next($request);
    }
}
