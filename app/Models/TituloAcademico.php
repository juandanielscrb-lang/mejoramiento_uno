<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TituloAcademico extends Model
{
    use HasFactory;

    public function egresados(){
        return $this->belongsToMany(Egresado::class, 'titulo_academico_egresados');
    }
}
