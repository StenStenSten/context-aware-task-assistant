<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckOnboarding
{
    /**
     * Handle an incoming request.
     * 
     * This middleware redirects users who haven't completed onboarding
     * to the onboarding page, except when they're already on onboarding routes.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && !Auth::user()->onboarding_completed) {
            // Skip redirect if already on onboarding routes
            $routeName = $request->route()->getName();
            if ($routeName !== 'onboarding.start' && $routeName !== 'onboarding.store') {
                return redirect()->route('onboarding.start');
            }
        }

        return $next($request);
    }
}