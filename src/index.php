<?php

    //inicia la sesion global en el controlador frontal
    session_start();

    // Si todavía existe el instalador, redirige a él
    // if (file_exists(__DIR__ . '/instalacion/instalacion.php')) {
    //     header('Location: instalacion/instalacion.php');
    //     exit;
    // }

        //determina el controlador a cargar desde la url o usa C_Usuario por defecto
    if (isset($_GET['controlador'])) {
        $nombreControlador = $_GET['controlador'];
    } else {
        $nombreControlador = "C_Usuario";
    }

        require_once __DIR__ . "/php/controlador/" . $nombreControlador . ".php";

        $controlador = new $nombreControlador();

        //determina el metodo a ejecutar desde la url o usa mostrarHome por defecto
    if (isset($_GET['metodo'])) {
        $metodo = $_GET['metodo'];
    } else {
        $metodo = "mostrarHome";
    }

        //ejecuta el metodo y guarda los datos que devuelve
        $datos = $controlador->$metodo();

        //carga la vista asignada por el controlador
    if (isset($controlador->vista)) {
        require_once $controlador->vista;
    }
