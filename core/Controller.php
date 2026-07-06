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

        require dirname(__DIR__) . "/app/Views/layouts/header.php";
        require dirname(__DIR__) . "/app/Views/layouts/navbar.php";
        require $contenido;
        require dirname(__DIR__) . "/app/Views/layouts/footer.php";
    }
}