<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];
    protected $casts = [
        'prescriptions' => 'json',
    ];

    public function appointment() {
        return $this->belongsTo(Appointment::class);
    }
}
