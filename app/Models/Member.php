<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    //
    protected $fillable = [
        'username',
        'password',
        'email',
        'phone'
    ];


    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
