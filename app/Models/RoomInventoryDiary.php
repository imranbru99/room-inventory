<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomInventoryDiary extends Model
{
    protected $table = 'b0552_diary';

    protected $fillable = ['entry_title', 'owner_name', 'closed_flag', 'entry_body', 'attachment_ref', 'minutes_spent'];

    protected $casts = ['closed_flag' => 'boolean'];
}
