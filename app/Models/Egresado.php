<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Egresado extends Model
{
    use HasFactory;

    public function empresas(){
        return $this->belongsToMany(Empresa::class, 'empresa_egresados');
    }

    public function areaconocimientos(){
        return $this->belongsToMany(AreaConocimiento::class, 'area_conocimiento_egresados');
    }

    public function tituloacademicos(){
        return $this->belongsToMany(TituloAcademico::class, 'titulo_academico_egresados');
    }

    public function ciudad(){
        return $this->belongsTo(Ciudad::class);
    }
}
