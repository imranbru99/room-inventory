<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomInventoryCrew extends Model
{
    protected $table = 'b0552_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'phone_no', 'hired_on', 'overtime_ok', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
