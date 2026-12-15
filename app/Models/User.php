<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

<<<<<<< HEAD
    protected $fillable = [
        'name',
        'last_name',
        'email',
        'password',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

=======
    
protected $fillable = [
    'username',
    'email',
    'status',
    'password',
];


    protected $hidden = [
        'password',
        'remember_token',
    ];

>>>>>>> f66d85d8c42f24b58b9c9b50724134e3a34c1a8c
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
<<<<<<< HEAD
            'deleted_at' => 'datetime',
=======
>>>>>>> f66d85d8c42f24b58b9c9b50724134e3a34c1a8c
        ];
    }
}