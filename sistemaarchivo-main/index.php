<?php
session_start();

// Incluir configuración necesaria
require_once("config/conexion.php");
require_once("config/router.php");

$pagina_actual = $router->obtener_pagina();
$vistas_sin_layout = ['login'];

if (!in_array($pagina_actual, $vistas_sin_layout)) {
    // Cargar header solo si NO estamos en el login
    include(APP_PATH . VIEWS_LAYOUTS . "header.php");
}

// Cargar la vista correspondiente según la ruta
$router->cargar_vista();

if (!in_array($pagina_actual, $vistas_sin_layout)) {
    // Cargar footer solo si NO estamos en el login
    include(APP_PATH . VIEWS_LAYOUTS . "footer.php");
}
?>
