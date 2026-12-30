<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckOnboarding
{
    /**
     * Redirect authenticated users who have not completed onboarding.
     *
     * @param  \Closure(\Illuminate\Http\Request): mixed  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && ! Auth::user()->onboarding_completed) {
            $routeName = $request->route()?->getName();
            $allowed = [
                'onboarding.start',
                'onboarding.store',
                'logout',
                'group-invitations.accept',
                'group-invitations.accept-id',
            ];

            if (! in_array($routeName, $allowed, true)) {
                return redirect()->route('onboarding.start');
            }
        }

        return $next($request);
    }
}
