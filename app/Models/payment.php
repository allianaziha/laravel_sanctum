<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model {
    protected $fillable = ['booking_id', 'metode_pembayaran', 'status_pembayaran', 'total'];

    public function booking() {
        return $this->belongsTo(Booking::class);
    }
}
