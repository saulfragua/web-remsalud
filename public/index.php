<?php

require_once "../config/config.php";
require_once '../core/Autoload.php';


use App\Core\Router;

$router = new Router();
$router->ejecutar();