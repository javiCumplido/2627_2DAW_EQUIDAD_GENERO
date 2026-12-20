<?php

require_once __DIR__ . "/C_AdminBase.php";
require_once __DIR__ . "/../modelo/M_Dificultad.php";

class C_Dificultad extends C_AdminBase
{
    public $vista;
    private $modelo;

    function __construct()
    {
        $this->modelo = new M_Dificultad();
    }

    private function errorListado($mensaje)
    {
        $_SESSION["error"] = $mensaje;
        $_SESSION["urlVolver"] = "index.php?controlador=C_Dificultad&metodo=listarDificultades";
        $this->vista = __DIR__ . "/../vista/v_error.php";
    }

    function listarDificultades()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $this->vista = __DIR__ . "/../vista/v_listarDificultades.php";
        return $this->modelo->obtenerDificultades();
    }

    function v_modificarDificultad()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $idDificultad = trim($_GET['id'] ?? '');
        if ($idDificultad === "") {
            $this->errorListado("No se ha introducido ningún dato");
            return;
        }

        $this->vista = __DIR__ . "/../vista/v_modificarDificultad.php";
        return $this->modelo->obtenerDificultad($idDificultad);
    }

    function modificarDificultad()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        if (!isset($_POST['idDificultad'], $_POST['cuadricula'], $_POST['tiempo'])) {
            $this->errorListado("Error al modificar dificultad");
            return;
        }

        $idDificultad = trim($_POST['idDificultad']);
        $cuadricula = trim($_POST['cuadricula']);
        $tiempo = trim($_POST['tiempo']);

        if ($idDificultad === "" || $cuadricula === "" || $tiempo === "") {
            $this->errorListado("Error al modificar dificultad");
            return;
        }

        if ($this->modelo->modificarDificultad($idDificultad, $cuadricula, $tiempo)) {
            $_SESSION["urlDestino"] = "index.php?controlador=C_Dificultad&metodo=listarDificultades";
            $_SESSION["mensaje"] = "Dificultad modificada correctamente";
            $this->vista = __DIR__ . "/../vista/v_correcto.php";
        } else {
            $this->errorListado("Error al modificar dificultad" . ($this->modelo->error ? ": " . $this->modelo->error : ""));
        }
    }
}