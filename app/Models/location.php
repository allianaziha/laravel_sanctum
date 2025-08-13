<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = ['nama', 'alamat', 'maps_link'];

    public function laps()
    {
        return $this->hasMany(Lap::class);
    }
}

