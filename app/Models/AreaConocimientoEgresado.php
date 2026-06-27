<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AreaConocimientoEgresado extends Model
{
    use HasFactory;

    public function areaconocimiento(){
        return $this->belongsTo(AreaConocimiento::class);
    }

    public function egresado(){
        return $this->belongsTo(Egresado::class);
    }
}
