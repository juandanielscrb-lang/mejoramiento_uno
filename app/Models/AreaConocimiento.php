<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AreaConocimiento extends Model
{
    use HasFactory;

    public function egresados(){
        return $this->belongsToMany(Egresado::class, 'area_conocimmiento_egresados');
    }
}
