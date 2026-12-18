<?php
    //inicia la sesion global en el controlador frontal
    session_start();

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

        // Avisa al iframe padre (app.php) si el usuario actual es admin o no
        $esAdmin = (($_SESSION['admin'] ?? false) === true) ? 'true' : 'false';
        echo "<script>if (window.parent && window.parent !== window) { window.parent.postMessage({ tipo: 'ESTADO_ADMIN', esAdmin: $esAdmin }, '*'); }</script>";
    }
?>