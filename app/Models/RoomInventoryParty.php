<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomInventoryParty extends Model
{
    protected $table = 'b0552_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'owner_name', 'channel_name', 'handler_name'];

    protected $casts = [];
}
