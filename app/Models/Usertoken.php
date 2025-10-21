<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usertoken extends Model
{
    protected $table="user_token";
    protected $fillable = [
        'token',
        'user_id',
        'valido_ate',
    ];
}
