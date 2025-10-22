<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Speciality extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    // RELACIONES
    public function doctors() {
        return $this->hasMany(Doctor::class);
    }
}
