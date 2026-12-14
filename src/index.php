<?php

    if(isset($_GET['controlador'])){
        $nombreControlador=$_GET['controlador'];
    }
    else{
        $nombreControlador="C_Usuario";
    }
if (isset($_GET['controlador'])) {
    $nombreControlador = $_GET['controlador'];
} else {
    $nombreControlador = "C_Cartas";
}

    require_once "php/controlador/" . $nombreControlador . ".php";

    $controlador = new $nombreControlador();

    if(isset($_GET['metodo'])){
        $metodo=$_GET['metodo'];
    }
    else{
        $metodo="mostrarHome";
    }
if (isset($_GET['metodo'])) {
    $metodo = $_GET['metodo'];
} else {
    $metodo = "inicio";
}

    $datos = $controlador->$metodo();

if (isset($controlador->vista)) {
    require_once $controlador->vista;
}
