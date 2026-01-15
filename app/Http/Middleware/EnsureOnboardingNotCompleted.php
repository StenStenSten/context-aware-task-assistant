<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureOnboardingNotCompleted
{
    /**
     * Handle an incoming request.
     * 
     * This middleware ensures that users who have already completed onboarding
     * cannot access the onboarding routes again.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->onboarding_completed) {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
