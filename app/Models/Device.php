<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    
    const CREATED_AT = 'createAt';

    const UPDATED_AT = 'updateAt';

    protected $table = 'devices';   // ใช้ table เดียวกับ Node.js
    public $timestamps = false;     // เพราะ Node.js ใช้ createAt/updateAt เอง

    protected $fillable = [
        'uid',
        'createAt',
        'updateAt',
    ];
}
