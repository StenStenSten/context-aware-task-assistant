<?php

namespace Tests\Unit;

use App\Models\Habit;
use App\Models\HabitCompletion;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HabitStreakTest extends TestCase
{
    use RefreshDatabase;

    public function test_current_streak_counts_consecutive_days_including_today(): void
    {
        Carbon::setTestNow('2026-04-26 12:00:00');

        $habit = Habit::factory()->create(['user_id' => User::factory()]);
        foreach ([0, 1, 2] as $daysAgo) {
            HabitCompletion::create([
                'habit_id' => $habit->id,
                'completed_at' => now()->subDays($daysAgo),
            ]);
        }

        $this->assertSame(3, $habit->currentStreak());
        $this->assertSame(3, $habit->longestStreak());
    }

    public function test_current_streak_is_zero_when_last_completion_is_older_than_yesterday(): void
    {
        Carbon::setTestNow('2026-04-26 12:00:00');

        $habit = Habit::factory()->create(['user_id' => User::factory()]);
        HabitCompletion::create([
            'habit_id' => $habit->id,
            'completed_at' => now()->subDays(3),
        ]);

        $this->assertSame(0, $habit->currentStreak());
        $this->assertSame(1, $habit->longestStreak());
    }

    public function test_longest_streak_uses_the_best_historical_run(): void
    {
        Carbon::setTestNow('2026-04-26 12:00:00');

        $habit = Habit::factory()->create(['user_id' => User::factory()]);
        foreach (['2026-04-20', '2026-04-21', '2026-04-22', '2026-04-25', '2026-04-26'] as $day) {
            HabitCompletion::create([
                'habit_id' => $habit->id,
                'completed_at' => $day.' 08:00:00',
            ]);
        }

        $this->assertSame(2, $habit->currentStreak());
        $this->assertSame(3, $habit->longestStreak());
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }
}
