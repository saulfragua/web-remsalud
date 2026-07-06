<?php

/**
 * ==========================================================
 * CONFIGURACIÓN GENERAL DEL SISTEMA
 * ==========================================================
 */

date_default_timezone_set('America/Bogota');

define('APP_NOMBRE', 'Remsalud SAS');
define('APP_VERSION', '1.0.0');

/**
 * ==========================================================
 * URL DEL PROYECTO
 * ==========================================================
 *
 * Ejemplo Local:
 * http://localhost/webremsalud/public
 *
 * Ejemplo Hosting:
 * https://midominio.com
 */

define('URL', 'http://localhost/web-remsalud/public');
define('RAIZ', dirname(__DIR__));
define('APP', RAIZ . '/app');

/**
 * ==========================================================
 * RUTAS DEL SISTEMA
 * ==========================================================
 */


define('CORE', RAIZ . '/core');
define('CONFIG', RAIZ . '/config');
define('PUBLICO', RAIZ . '/public');

/**
 * ==========================================================
 * CONFIGURACIÓN DE ERRORES
 * ==========================================================
 */

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/**
 * ==========================================================
 * SESIONES
 * ==========================================================
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}