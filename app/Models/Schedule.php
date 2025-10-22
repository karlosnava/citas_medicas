<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];
    protected $casts = [
        'day_of_week' => 'integer',
        'start_time'  => 'datetime',
    ];

    public function doctor() {
        return $this->belongsTo(Doctor::class);
    }
}
