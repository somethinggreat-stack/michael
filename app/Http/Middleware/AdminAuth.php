<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Guard the dashboard. Anyone who isn't logged in is sent to the login
     * screen with their intended URL remembered.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()
                ->guest(route('admin.login.show'))
                ->with('error', 'Please log in to continue.');
        }

        return $next($request);
    }
}
