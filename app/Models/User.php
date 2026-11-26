<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';

    public $timestamps = false;

    protected $fillable = [
        'username',
        'password',
        'full_name',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getAuthPasswordName()
    {
        return 'password';
    }
}