<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TituloAcademicoEgresado extends Model
{
    use HasFactory;

    public function egresado(){
        return $this->belongsTo(Egresado::class);
    }

    public function tituloegresado(){
        return $this->belongsTo(TituloAcademico::class);
    }
}
