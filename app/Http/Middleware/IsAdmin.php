<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Check if the user is logged in and has 'is_admin' column = 1
        if (Auth::check() && Auth::user()->is_admin) {
            return $next($request);
        }

        // Otherwise, redirect to home page
        return redirect('/')->with('error', 'You do not have admin access.');
    }
}
