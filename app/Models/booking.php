<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model {
    protected $fillable = ['user_id', 'lap_id', 'tanggal_pesanan', 'jam_mulai','jam_selesai', 'total_harga', 'status'];

    public function lap() {
        return $this->belongsTo(Lap::class);
    }

    public function payment() {
        return $this->hasOne(Payment::class);
    }

    public function user() {
        return $this->belongsTo(User::class, 'id_user');
    }

}


