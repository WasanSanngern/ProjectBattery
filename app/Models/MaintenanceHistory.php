<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'maintenance_date',
        'description',
        'status',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }
}
