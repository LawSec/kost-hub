<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    //
    protected $guarded = [];

    // Hubungan ke Penghuni
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Hubungan ke Kamar
    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
