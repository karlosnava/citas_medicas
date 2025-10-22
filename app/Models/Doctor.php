<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    // RELACIONES
    public function user() {
        return $this->belongsTo(User::class);
    }

    public function speciality() {
        return $this->belongsTo(Speciality::class);
    }

    public function schedules() {
        return $this->hasMany(Schedule::class);
    }

    public function appointments() {
        return $this->hasMany(Appointment::class);
    }
}
