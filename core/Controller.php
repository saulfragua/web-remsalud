<?php

namespace App\Core;

class Controller
{
    protected function vista(string $vista, array $datos = []): void
    {
        extract($datos);

        $contenido = dirname(__DIR__) . "/app/Views/{$vista}.php";

        if (!file_exists($contenido)) {
            die("Error: la vista {$vista} no existe.");
        }

        require_once dirname(__DIR__) . "/app/Views/layouts/master.php";
    }
}