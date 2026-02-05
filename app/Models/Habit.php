<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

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

    /*
    |--------------------------------------------------------------------------
    | Automatic frequency calculation
    |--------------------------------------------------------------------------
    | Whenever a habit is created or updated, automatically compute
    | the next_suggested_at timestamp based on its frequency.
    */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($habit) {
            $habit->next_suggested_at = $habit->calculateNextSuggestedAt();
        });

        static::updating(function ($habit) {
            $habit->next_suggested_at = $habit->calculateNextSuggestedAt();
        });
    }

    public function calculateNextSuggestedAt()
    {
        $now = Carbon::now();

        // Simple fixed presets
        switch ($this->frequency) {
            case 'daily':
                return $now->addDay();

            case 'weekly':
                return $now->addWeek();

            case '2/week':
                return $now->addDays(3);

            case 'monthly':
                return $now->addMonth();
        }

        // Handle custom formats
        return $this->calculateCustomFrequency($this->frequency);
    }
    private function calculateCustomFrequency($frequency)
    {
        // Normalize input
        $frequency = strtolower(trim($frequency));

        // "every 10 days"
        if (preg_match('/every\s+(\d+)\s+days?/', $frequency, $matches)) {
            return now()->addDays($matches[1]);
        }

        // "10 days"
        if (preg_match('/(\d+)\s*days?/', $frequency, $matches)) {
            return now()->addDays($matches[1]);
        }

        // "3/week"
        if (preg_match('/(\d+)\/week/', $frequency, $matches)) {
            return now()->addDays(floor(7 / $matches[1]));
        }

        // "2/month"
        if (preg_match('/(\d+)\/month/', $frequency, $matches)) {
            return now()->addDays(floor(30 / $matches[1]));
        }

        // Default fallback: daily
        return now()->addDay();
    }
}
