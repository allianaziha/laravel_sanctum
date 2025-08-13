<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model {
    protected $fillable = ['user_id','lap_id', 'nilai', 'komentar'];

    public function lap() {
        return $this->belongsTo(Lap::class);
    }

    public function user() {
        return $this->belongsTo(User::class, 'id_user');
    }
}

