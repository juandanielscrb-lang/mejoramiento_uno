<?php

namespace App\Http\Controllers;
use App\Models\Egresado;

use Illuminate\Http\Request;

class ConsultasController extends Controller
{
    //2.1
    public function titulos(){
        $egresados = Egresado::with('tituloacademicos')->get();
        return '<pre>' .json_encode($egresados, JSON_PRETTY_PRINT) . '</pre>';
    }

    //2.2
    public function ubicacion(){
        return Egresado::with('ciudad.departamento.pais')->get();
    }

    //2.3 
    public function empresa(){
        return Egresado::with('empresas')->get();
    }
}
