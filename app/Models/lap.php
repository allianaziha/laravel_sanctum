<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lap extends Model {
    protected $fillable = ['nama', 'harga_per_jam', 'location_id', 'kategori', 'deskripsi'];

    public function location() {
        return $this->belongsTo(Location::class);
    }

    public function bookings() {
        return $this->hasMany(Booking::class);
    }

    public function ratings() {
        return $this->hasMany(Rating::class);
    }
}

