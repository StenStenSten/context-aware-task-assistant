<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckOnboarding
{
    public function handle(Request $request, Closure $next)
    {
        // Skip redirect if already on onboarding
        if (auth()->check() && !auth()->user()->profile && $request->route()->getName() !== 'onboarding.start') {
            return redirect()->route('onboarding.start');
        }

        return $next($request);
    }
}