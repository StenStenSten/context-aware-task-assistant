<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            if (auth()->check()) {
                $user = auth()->user();

                $notifications = $user->notifications()
                    ->orderByRaw("
                        CASE
                            WHEN data->>'type' = 'onboarding_incomplete' THEN 0
                            ELSE 1
                        END
                    ")
                    ->orderByDesc('created_at')
                    ->limit(10)
                    ->get();

                $view->with([
                    'navbarNotifications' => $notifications,
                    'navbarUnreadCount' => $user->unreadNotifications()->count(),
                ]);
            }
        });
    }
}
