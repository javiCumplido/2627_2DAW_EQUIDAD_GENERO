<?php
// Controlador frontal: recibe el controlador y el metodo por URL, carga la clase correspondiente
// (el archivo se llama igual que la clase: C_Usuario -> php/controlador/C_Usuario.php),
// ejecuta el metodo y pinta la vista que asigne.
session_start();

const CONTROLADOR_POR_DEFECTO = 'C_Usuario';
const METODO_POR_DEFECTO = 'mostrarHome';
const RUTA_CONTROLADORES = __DIR__ . '/php/controlador/';

// Carga la clase del controlador pedido por URL o el controlador por defecto.
// Solo admite nombres de clase validos (mayuscula inicial y luego letras o guion bajo) cuyo archivo exista.
// Devuelve string: nombre de la clase cargada.
function cargarControlador(): string
{
    $nombreControlador = trim($_GET['controlador'] ?? '') ?: CONTROLADOR_POR_DEFECTO;
    $esNombreValido = preg_match('/^[A-Z][A-Za-z_]+$/', $nombreControlador) === 1;

    if (!$esNombreValido) {
        http_response_code(404);
        exit('Controlador no valido');
    }

    $archivo = RUTA_CONTROLADORES . $nombreControlador . '.php';
    if (!file_exists($archivo)) {
        http_response_code(404);
        exit('Controlador no encontrado');
    }

    require_once $archivo;
    return $nombreControlador;
}

$nombreControlador = cargarControlador();
$controlador = new $nombreControlador();

$metodo = $_GET['metodo'] ?? METODO_POR_DEFECTO;
if (!method_exists($controlador, $metodo)) {
    http_response_code(404);
    exit('Metodo no encontrado');
}

$datos = $controlador->$metodo();

if (isset($controlador->vista)) {
    require_once $controlador->vista;
}
