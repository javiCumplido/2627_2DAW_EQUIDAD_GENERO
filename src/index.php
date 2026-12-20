<?php
// Controlador frontal: recibe el controlador y el metodo por URL, carga la clase correspondiente
// (el archivo se llama igual que la clase: C_Usuario -> php/controlador/C_Usuario.php),
// ejecuta el metodo y pinta la vista que asigne.
session_start();

const CONTROLADOR_POR_DEFECTO = 'C_Usuario';
const METODO_POR_DEFECTO = 'mostrarHome';
const RUTA_CONTROLADORES = __DIR__ . '/php/controlador/';

// Dice si un nombre de controlador sigue la forma del equipo: mayuscula inicial y despues
// letras o guion bajo. Sin expresiones regulares.
// $nombre (string): nombre recibido por URL.
// Devuelve bool
function esNombreValido(string $nombre): bool
{
    $mayusculas = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $letras = $mayusculas . 'abcdefghijklmnopqrstuvwxyz_';

    if ($nombre === '' || strpos($mayusculas, $nombre[0]) === false) {
        return false;
    }

    for ($i = 1; $i < strlen($nombre); $i++) {
        if (strpos($letras, $nombre[$i]) === false) {
            return false;
        }
    }

    return true;
}

// Carga la clase del controlador pedido por URL o el controlador por defecto.
// Solo admite nombres de clase validos (mayuscula inicial y luego letras o guion bajo) cuyo archivo exista.
// Devuelve string: nombre de la clase cargada.
function cargarControlador(): string
{
    $nombreControlador = trim($_GET['controlador'] ?? '') ?: CONTROLADOR_POR_DEFECTO;
    $esNombreValido = esNombreValido($nombreControlador);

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
