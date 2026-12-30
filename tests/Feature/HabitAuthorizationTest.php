<?php

namespace Tests\Feature;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HabitAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_view_another_users_habit(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $habit = Habit::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($intruder)->get('/habits/'.$habit->id)->assertForbidden();
    }

    public function test_owner_can_log_habit_completion(): void
    {
        $user = User::factory()->create();
        $habit = Habit::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->post('/habits/'.$habit->id.'/complete')
            ->assertRedirect();

        $this->assertDatabaseHas('habit_completions', ['habit_id' => $habit->id]);
    }
}
