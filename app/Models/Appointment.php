<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\AppointmentEnum;
use App\Models\Scopes\VerifyRole;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;

#[ScopedBy([VerifyRole::class])]
class Appointment extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];
    protected $casts = [
        'date'       => 'date',
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
        'status'     => AppointmentEnum::class,
    ];

    // Accesores
    public function start():Attribute {
        return Attribute::make(
            get: function () {
                $date = $this->date->format("Y-m-d");
                $time = $this->start_time->format("H:i:s");
                return Carbon::parse("{$date} {$time}");
            }
        );
    }
    
    public function end():Attribute {
        return Attribute::make(
            get: function () {
                $date = $this->date->format("Y-m-d");
                $time = $this->end_time->format("H:i:s");
                return Carbon::parse("{$date} {$time}");
            }
        );
    }

    public function patient() {
        return $this->belongsTo(Patient::class);
    }

    public function doctor() {
        return $this->belongsTo(Doctor::class);
    }

    public function consultation() {
        return $this->hasOne(Consultation::class);
    }
}
