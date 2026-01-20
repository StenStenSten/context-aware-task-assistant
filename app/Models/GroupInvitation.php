<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupInvitation extends Model
{
    protected $fillable = [
        'group_id',
        'email',
        'token',
        'accepted_at',
    ];

    protected $dates = ['accepted_at'];

    public function group()
    {
        return $this->belongsTo(Group::class);
    }
}
