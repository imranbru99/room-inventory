<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomInventorySupply extends Model
{
    protected $table = 'b0552_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'lead_days', 'next_delivery', 'preferred', 'contract_until'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'contract_until' => 'date'];
}
