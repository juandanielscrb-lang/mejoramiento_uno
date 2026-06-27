<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpresaEgresado extends Model
{
    use HasFactory;

    public function egresado(){
        return $this->belongsTo(Egresado::class);
    }

    public function empresa(){
        return $this->belongsTo(Empresa::class);
    }
}
