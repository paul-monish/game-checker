<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if the user is not authenticated or if their role is not 1
        if (!Auth::check() || Auth::user()->role != 1) {
            return redirect()->route('login');  // Redirect to login page if conditions are not met
        }
        // If the user is authenticated and their role is 1, allow them to proceed
        return $next($request);
    }
}
