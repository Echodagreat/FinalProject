<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** factory helper */
    use HasFactory, Notifiable;

    /**
     * fields we can save
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * hide these fields
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * field type changes
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
