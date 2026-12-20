<?php
/**
 * Controlador frontal: recibe el controlador y el metodo por URL, carga la clase correspondiente
 * (el archivo se llama como la clase en kebab-case: C_Usuario -> php/controlador/c-usuario.php),
 * ejecuta el metodo y pinta la vista que asigne.
 */
session_start();

const CONTROLADOR_POR_DEFECTO = 'C_Usuario';
const METODO_POR_DEFECTO = 'mostrarHome';
const RUTA_CONTROLADORES = __DIR__ . '/php/controlador/';

/**
 * Convierte el nombre de una clase al nombre de su archivo en kebab-case.
 *
 * @param string $clase Nombre de la clase, por ejemplo C_PartidasPersonalizadas.
 * @return string Nombre de archivo sin extension, por ejemplo c-partidas-personalizadas.
 */
function obtenerArchivoControlador(string $clase): string
{
    $conGuiones = preg_replace('/(?<!^)[A-Z]/', '-$0', str_replace('_', '-', $clase));
    $minusculas = strtolower(preg_replace('/-+/', '-', $conGuiones));
    return ltrim($minusculas, '-');
}

/**
 * Carga la clase del controlador pedido por URL o el controlador por defecto.
 * Solo admite nombres de clase validos cuyo archivo exista.
 *
 * @return string Nombre de la clase cargada.
 */
function cargarControlador(): string
{
    $nombreControlador = trim($_GET['controlador'] ?? '') ?: CONTROLADOR_POR_DEFECTO;
    $esNombreValido = preg_match('/^[A-Z][A-Za-z_]+$/', $nombreControlador) === 1;

    if (!$esNombreValido) {
        http_response_code(404);
        exit('Controlador no valido');
    }

    $archivo = RUTA_CONTROLADORES . obtenerArchivoControlador($nombreControlador) . '.php';
    if (!is_file($archivo)) {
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
