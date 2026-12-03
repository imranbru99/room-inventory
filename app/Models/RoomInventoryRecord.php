<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomInventoryRecord extends Model
{
    protected $table = 'b0552_record';

    protected $fillable = ['sku_code', 'bin_code', 'on_hand', 'priority_band', 'money_amount', 'renewal_on'];

    protected $casts = ['money_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
