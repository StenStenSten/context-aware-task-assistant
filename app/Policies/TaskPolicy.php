<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * Personal tasks are visible only to their owner.
     * Group tasks are shared: any member of the group may view, update, and delete them.
     */
    public function view(User $user, Task $task): bool
    {
        if ($task->group_id) {
            return $task->group()
                ->whereHas('users', fn ($query) => $query->where('users.id', $user->id))
                ->exists();
        }

        return $task->user_id === $user->id;
    }

    public function update(User $user, Task $task): bool
    {
        return $this->view($user, $task);
    }

    public function delete(User $user, Task $task): bool
    {
        return $this->view($user, $task);
    }
}
