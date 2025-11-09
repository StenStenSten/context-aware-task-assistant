<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckOnboarding
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && !auth()->user()->profile) {
            return redirect()->route('onboarding.start');
        }

        return $next($request);
    }
}