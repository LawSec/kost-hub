<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    //
    protected $guarded = [];

    public function occupants()
    {
        return $this->hasMany(User::class, 'room_id');
    }
}
