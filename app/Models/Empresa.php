<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    use HasFactory;

    public function egresados(){
        return $this->belongToMany(Egresado::class, 'empresa_egresados');
    }
}
