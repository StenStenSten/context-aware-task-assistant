<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Habit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'frequency',
        'context',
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
}
