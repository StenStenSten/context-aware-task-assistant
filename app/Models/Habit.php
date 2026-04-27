<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Habit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'frequency',
        'context',
        'lat',
        'lng',
        'radius_m',
        'last_completed_at',
        'next_suggested_at',
    ];

    protected $casts = [
        'context' => 'array',
        'last_completed_at' => 'datetime',
        'next_suggested_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function completions(): HasMany
    {
        return $this->hasMany(HabitCompletion::class);
    }

    public function complete(?Carbon $at = null): void
    {
        $at ??= Carbon::now();

        DB::transaction(function () use ($at) {
            $this->completions()->create(['completed_at' => $at]);
            $this->last_completed_at = $at;
            $this->next_suggested_at = $this->calculateNextSuggestedAt($at);
            $this->save();
        });
    }

    public function completedToday(): bool
    {
        return $this->completions()
            ->whereDate('completed_at', Carbon::today())
            ->exists();
    }

    public function currentStreak(): int
    {
        $keys = $this->completionDayKeys();
        if ($keys->isEmpty()) {
            return 0;
        }

        $lookup = array_fill_keys($keys->all(), true);
        $today = Carbon::today()->format('Y-m-d');
        $yesterday = Carbon::yesterday()->format('Y-m-d');

        if (isset($lookup[$today])) {
            $cursor = Carbon::today();
        } elseif (isset($lookup[$yesterday])) {
            $cursor = Carbon::yesterday();
        } else {
            return 0;
        }

        $streak = 0;
        while (isset($lookup[$cursor->format('Y-m-d')])) {
            $streak++;
            $cursor = $cursor->copy()->subDay();
        }

        return $streak;
    }

    public function longestStreak(): int
    {
        $keys = $this->completionDayKeys();
        if ($keys->isEmpty()) {
            return 0;
        }

        $sorted = $keys->sort()->values();
        $best = 1;
        $run = 1;
        $prev = Carbon::parse($sorted[0])->startOfDay();

        for ($i = 1; $i < $sorted->count(); $i++) {
            $day = Carbon::parse($sorted[$i])->startOfDay();
            if ($prev->copy()->addDay()->equalTo($day)) {
                $run++;
                $best = max($best, $run);
            } else {
                $run = 1;
            }
            $prev = $day;
        }

        return $best;
    }

    protected function completionDayKeys(): Collection
    {
        return $this->completions()
            ->orderBy('completed_at')
            ->pluck('completed_at')
            ->map(fn ($dt) => Carbon::parse($dt)->format('Y-m-d'))
            ->unique()
            ->values();
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Habit $habit) {
            $habit->next_suggested_at = $habit->calculateNextSuggestedAt(Carbon::now());
        });

        static::updating(function (Habit $habit) {
            if ($habit->isDirty('frequency')) {
                $base = $habit->last_completed_at?->copy() ?? Carbon::now();
                $habit->next_suggested_at = $habit->calculateNextSuggestedAt($base);
            }
        });
    }

    public function calculateNextSuggestedAt(?Carbon $from = null): Carbon
    {
        $base = ($from ?? $this->last_completed_at ?? Carbon::now())->copy();
        $frequency = $this->frequency ?? 'daily';

        return match ($frequency) {
            'daily' => $base->copy()->addDay(),
            'weekly' => $base->copy()->addWeek(),
            '2/week' => $base->copy()->addDays(3),
            'monthly' => $base->copy()->addMonth(),
            default => $this->calculateCustomFrequency($frequency, $base),
        };
    }

    private function calculateCustomFrequency(string $frequency, Carbon $base): Carbon
    {
        $frequency = strtolower(trim($frequency));

        if (preg_match('/every\s+(\d+)\s+days?/', $frequency, $matches)) {
            return $base->copy()->addDays((int) $matches[1]);
        }

        if (preg_match('/(\d+)\s*days?/', $frequency, $matches)) {
            return $base->copy()->addDays((int) $matches[1]);
        }

        if (preg_match('/(\d+)\/week/', $frequency, $matches)) {
            $n = max(1, (int) $matches[1]);

            return $base->copy()->addDays((int) floor(7 / $n));
        }

        if (preg_match('/(\d+)\/month/', $frequency, $matches)) {
            $n = max(1, (int) $matches[1]);

            return $base->copy()->addDays((int) floor(30 / $n));
        }

        return $base->copy()->addDay();
    }
}
