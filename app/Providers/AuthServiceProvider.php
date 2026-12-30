<?php

namespace App\Providers;

use App\Models\Group;
use App\Models\Habit;
use App\Models\Task;
use App\Policies\GroupPolicy;
use App\Policies\HabitPolicy;
use App\Policies\TaskPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Task::class => TaskPolicy::class,
        Habit::class => HabitPolicy::class,
        Group::class => GroupPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
