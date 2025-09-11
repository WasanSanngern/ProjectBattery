<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Battery extends Model
{
    use HasFactory;

    protected $fillable = [
        'warranty_code',
        'brand',
        'model',
        'voltage',
        'capacity',
        'installation_date',
    ];
}
