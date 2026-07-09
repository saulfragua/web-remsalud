<?php

require_once APP . "/Views/layouts/header.php";
require_once APP . "/Views/layouts/navbar.php";

if (!isset($contenido) || !file_exists($contenido)) {
    die("Error: no se encontró el contenido de la vista.");
}

require_once $contenido;

require_once APP . "/Views/layouts/whatsapp.php";
require_once APP . "/Views/layouts/tarjeta.php";
require_once APP . "/Views/layouts/footer.php";