<?php

    session_start();

if (isset($_GET['controlador'])) {
    $nombreControlador = $_GET['controlador'];
} else {
    $nombreControlador = "C_Usuario";
}

    require_once __DIR__ . "/php/controlador/" . $nombreControlador . ".php";

    $controlador = new $nombreControlador();

if (isset($_GET['metodo'])) {
    $metodo = $_GET['metodo'];
} else {
    $metodo = "mostrarHome";
}

    $datos = $controlador->$metodo();

if (isset($controlador->vista)) {
    require_once $controlador->vista;
    echo '<script src="js/musica.js"></script>';
}