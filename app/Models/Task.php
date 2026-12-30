<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'group_id',
        'title',
        'description',
        'status',
        'priority',
        'due_at',
        'location',
    ];

    protected $casts = [
        'location' => 'array',
        'due_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function toAiContext()
    {
        return "Task: {$this->title}, Due: {$this->due_at->diffForHumans()}, Priority: {$this->priority}";
    }
}
