<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Rider extends Authenticatable
{
    use Notifiable;

    protected $table = 'tbl_rider';
    protected $primaryKey = 'rider_id'; 
    public $timestamps = false;

    protected $fillable = [
        'name',
        'email',
        'contact_number',
        'password',
        'role',
        'photo',
    ];
}

