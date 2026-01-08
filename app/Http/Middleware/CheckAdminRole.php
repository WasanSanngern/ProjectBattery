<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminRole
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the logged-in user has the 'admin' usertype
        if (Auth::check() && Auth::user()->usertype == 'admin') {
            // If yes, allow access
            return $next($request);
        }

        // If not an admin, redirect to the regular user dashboard
        return redirect('/dashboard');
    }
}
