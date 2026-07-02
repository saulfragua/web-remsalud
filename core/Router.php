<?php

namespace App\Core;

class Router
{
    public function ejecutar()
    {
        $url = $_GET['url'] ?? 'inicio/index';
        $url = trim($url, '/');

        $segmentos = explode('/', $url);

        // Evita que intente cargar PublicController
        if (($segmentos[0] ?? '') === 'public') {
            array_shift($segmentos);
        }

        $controlador = ucfirst($segmentos[0] ?? 'inicio') . 'Controller';
        $metodo = $segmentos[1] ?? 'index';
        $parametros = array_slice($segmentos, 2);

        $archivoControlador = dirname(__DIR__) . "/app/Controllers/{$controlador}.php";

        if (!file_exists($archivoControlador)) {
            die("No existe el controlador {$controlador}");
        }

        require_once $archivoControlador;

        $claseControlador = "App\\Controllers\\{$controlador}";

        if (!class_exists($claseControlador)) {
            die("La clase {$claseControlador} no existe.");
        }

        $objeto = new $claseControlador();

        if (!method_exists($objeto, $metodo)) {
            die("No existe el método {$metodo}");
        }

        call_user_func_array([$objeto, $metodo], $parametros);
    }
}