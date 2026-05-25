<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = ['trainer_id', 'member_id', 'title', 'schedule_date', 'start_time', 'end_time', 'notes'];
    public function trainer() { return $this->belongsTo(Trainer::class); }
    public function member()  { return $this->belongsTo(Member::class); }
}