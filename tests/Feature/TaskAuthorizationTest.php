<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_and_view_own_task(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/tasks', [
            'title' => 'Write report',
            'priority' => 'high',
            'status' => 'pending',
        ])->assertRedirect('/tasks');

        $this->assertDatabaseHas('tasks', [
            'user_id' => $user->id,
            'title' => 'Write report',
        ]);

        $task = Task::first();

        $this->actingAs($user)->get('/tasks/'.$task->id)->assertOk()->assertSee('Write report');
    }

    public function test_user_cannot_view_or_update_another_users_task(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $owner->id, 'title' => 'Private task']);

        $this->actingAs($intruder)->get('/tasks/'.$task->id)->assertForbidden();
        $this->actingAs($intruder)->put('/tasks/'.$task->id, [
            'title' => 'Hacked',
            'status' => 'completed',
            'priority' => 'low',
        ])->assertForbidden();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Private task',
        ]);
    }

    public function test_guest_cannot_create_tasks(): void
    {
        $this->post('/tasks', ['title' => 'Nope'])->assertRedirect('/login');
        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_group_member_can_view_and_update_shared_group_task(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();
        $group = \App\Models\Group::create([
            'name' => 'Shared Work',
            'owner_id' => $owner->id,
        ]);
        $group->users()->attach($owner->id, ['role' => 'owner']);
        $group->users()->attach($member->id, ['role' => 'member']);

        $task = Task::factory()->create([
            'user_id' => $owner->id,
            'group_id' => $group->id,
            'title' => 'Shared task',
        ]);

        $this->actingAs($member)->get('/tasks/'.$task->id)->assertOk()->assertSee('Shared task');
        $this->actingAs($member)->put('/tasks/'.$task->id, [
            'title' => 'Updated by member',
            'status' => 'in_progress',
            'priority' => 'medium',
        ])->assertRedirect();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated by member',
        ]);

        $this->actingAs($member)->delete('/tasks/'.$task->id)->assertRedirect();
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_group_member_can_create_group_task_from_task_form(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();
        $group = \App\Models\Group::create([
            'name' => 'Shared Work',
            'owner_id' => $owner->id,
        ]);
        $group->users()->attach($owner->id, ['role' => 'owner']);
        $group->users()->attach($member->id, ['role' => 'member']);

        $this->actingAs($member)->post('/tasks', [
            'title' => 'Member created group task',
            'priority' => 'medium',
            'status' => 'pending',
            'group_id' => $group->id,
        ])->assertRedirect('/groups/'.$group->id);

        $this->assertDatabaseHas('tasks', [
            'user_id' => $member->id,
            'group_id' => $group->id,
            'title' => 'Member created group task',
        ]);
    }

    public function test_group_member_cannot_create_task_via_group_task_endpoint(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();
        $group = \App\Models\Group::create([
            'name' => 'Shared Work',
            'owner_id' => $owner->id,
        ]);
        $group->users()->attach($owner->id, ['role' => 'owner']);
        $group->users()->attach($member->id, ['role' => 'member']);

        $this->actingAs($member)->post('/groups/'.$group->id.'/tasks', [
            'title' => 'Endpoint task',
        ])->assertForbidden();

        $this->assertDatabaseMissing('tasks', [
            'group_id' => $group->id,
            'title' => 'Endpoint task',
        ]);
    }

    public function test_group_admin_can_create_task_via_group_task_endpoint(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create();
        $group = \App\Models\Group::create([
            'name' => 'Shared Work',
            'owner_id' => $owner->id,
        ]);
        $group->users()->attach($owner->id, ['role' => 'owner']);
        $group->users()->attach($admin->id, ['role' => 'admin']);

        $this->actingAs($admin)->post('/groups/'.$group->id.'/tasks', [
            'title' => 'Admin endpoint task',
        ])->assertRedirect();

        $this->assertDatabaseHas('tasks', [
            'user_id' => $admin->id,
            'group_id' => $group->id,
            'title' => 'Admin endpoint task',
        ]);
    }
}
