<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class Account extends Authenticatable
{

   use Notifiable;

     public $table = "accounts";



       protected $fillable = [
        'email',
        'password',
        'full_name',
        'role',
        'status',
        'verified',
       ];

        protected $hidden = [
            'password',
        ];
}
