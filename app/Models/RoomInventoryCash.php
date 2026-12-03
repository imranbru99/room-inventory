<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomInventoryCash extends Model
{
    protected $table = 'b0552_cash';

    protected $fillable = ['money_title', 'issued_on', 'method_name', 'reference_code', 'currency_code', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'approved_flag' => 'boolean'];
}
