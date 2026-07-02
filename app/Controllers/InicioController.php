<?php

namespace App\Controllers;

use App\Core\Controller;

class InicioController extends Controller
{
    public function index()
    {
        $this->vista('inicio/index', [

            'titulo' => 'Remsalud'

        ]);
    }
}