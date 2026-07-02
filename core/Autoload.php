<?php

spl_autoload_register(function ($clase) {

    $clase = str_replace('App\\', '', $clase);
    $clase = str_replace('\\', DIRECTORY_SEPARATOR, $clase);

    $ruta = dirname(__DIR__) . DIRECTORY_SEPARATOR . $clase . '.php';

    if (file_exists($ruta)) {
        require_once $ruta;
    }
});