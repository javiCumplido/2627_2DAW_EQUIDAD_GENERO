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

    // solo carga el controlador si existe su archivo
    $archivoControlador = __DIR__ . "/php/controlador/" . $nombreControlador . ".php";
    if (!is_file($archivoControlador)) {
        http_response_code(404);
        exit('Controlador no encontrado');
    }
        require_once $archivoControlador;

        $controlador = new $nombreControlador();

        //determina el metodo a ejecutar desde la url o usa mostrarHome por defecto
    if (isset($_GET['metodo'])) {
        $metodo = $_GET['metodo'];
    } else {
        $metodo = "mostrarHome";
    }

        //ejecuta el metodo y guarda los datos que devuelve
    // un metodo que no existe o no es publico se responde con 404 y no con un error del servidor
    if (!is_callable([$controlador, $metodo])) {
        http_response_code(404);
        exit('Metodo no encontrado');
    }

        $datos = $controlador->$metodo();

        //carga la vista asignada por el controlador
    if (isset($controlador->vista)) {
        require_once $controlador->vista;
    }
