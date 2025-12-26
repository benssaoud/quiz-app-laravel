<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'module', 'group'];

    protected $hidden = ['password', 'remember_token'];

    public function quizzes()
    {
        return $this->hasMany(Quiz::class, 'professor_id');
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }
}
