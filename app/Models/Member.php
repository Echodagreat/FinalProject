<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'user_id', 'first_name', 'last_name', 'email',
        'phone', 'address', 'birthdate', 'gender',
    ];
    public function memberships() { return $this->hasMany(Membership::class); }
    public function payments()    { return $this->hasMany(Payment::class); }
    public function trainers()
    {
        // trainer and member link table
        return $this->belongsToMany(
            Trainer::class,
            'trainer_member',
            'member_id',
            'trainer_id'
        );
    }


    public function schedules()   { return $this->hasMany(Schedule::class); }
    public function activeMembership()
    {
        return $this->hasOne(Membership::class)->where('status', 'active')->latest();
    }
}