<?php

namespace App\Core;

class Controller
{
    protected function vista(string $vista, array $datos = []): void
    {
        extract($datos);

        $contenido = APP . "/Views/{$vista}.php";

        if (!file_exists($contenido)) {
            die("Error: la vista {$vista} no existe.");
        }

        require APP . "/Views/layouts/master.php";
    }
}