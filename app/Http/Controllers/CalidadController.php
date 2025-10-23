<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalidadController extends Controller
{
    public function index()
    {
        // Página principal de la exposición
        return view('calidad.index');
    }

    public function gitflow()
    {
        // Explica GitFlow y CI/CD
        return view('calidad.gitflow');
    }

    public function automatizacion()
    {
        // Explica pipelines, pruebas, linting, etc.
        return view('calidad.automatizacion');
    
    }
        public function validaciones()
    {
        // Explica pipelines, pruebas, linting, etc.
        return view('calidad.validaciones');
    
    }
public function roles()
{
    return view('calidad.roles');
}
    public function ejemplo()
    {
        // Ejemplo completo con Laravel
        return view('calidad.ejemplo');
    }

}
