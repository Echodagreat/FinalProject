<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
    protected $fillable = ['user_id', 'first_name', 'last_name', 'email', 'phone', 'specialty'];
    public function members()
    {
        return $this->belongsToMany(Member::class, 'trainer_member', 'trainer_id', 'member_id');

    }

    public function schedules() { return $this->hasMany(Schedule::class); }
}

