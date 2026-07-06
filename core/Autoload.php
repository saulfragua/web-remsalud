<?php

spl_autoload_register(function ($clase) {

    $clase = str_replace('App\\', '', $clase);
    $clase = str_replace('\\', DIRECTORY_SEPARATOR, $clase);

    $base = dirname(__DIR__);

    $rutas = [
        $base . DIRECTORY_SEPARATOR . $clase . '.php',
        $base . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . $clase . '.php',
        $base . DIRECTORY_SEPARATOR . 'core' . DIRECTORY_SEPARATOR . basename($clase) . '.php',
    ];

    foreach ($rutas as $ruta) {
        if (file_exists($ruta)) {
            require_once $ruta;
            return;
        }
    }

    die("No se encontró la clase: " . $clase);
});