<?php

class C_AdminBase
{
    public $vista;

    protected function idAdminSesion()
    {
        return (int) ($_SESSION['id'] ?? 0);
    }

    protected function esSuperAdminSesion()
    {
        return (($_SESSION['admin'] ?? false) === true)
            && (($_SESSION['superAdmin'] ?? false) === true);
    }

    protected function requiereAdmin()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (($_SESSION['admin'] ?? false) !== true) {
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
            $this->vista = __DIR__ . "/../vista/v_accesoDenegado.php";
            return false;
        }

        return true;
    }

    protected function requiereSuperAdmin()
    {
        if (!$this->requiereAdmin() || !$this->esSuperAdminSesion()) {$_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=listarUsuarios";
            $this->vista = __DIR__ . "/../vista/v_accesoDenegado.php";
            return false;
        }

        return true;
    }
}