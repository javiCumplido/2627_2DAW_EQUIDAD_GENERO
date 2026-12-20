<?php
// Controlador base de las paginas de administrador (partidas personalizadas y salas).
// Guarda la vista que se pintara y comprueba la sesion de administrador que comparten.
class C_AdminBase
{
    public $vista;

    //id del admin conectado, o 0 si no hay sesion de admin
    protected function idAdminSesion()
    {
        if (($_SESSION['admin'] ?? false) !== true) {
            return 0;
        }
        return (int) ($_SESSION['id'] ?? 0);
    }

    //el superadmin gestiona las partidas y las salas de todos los administradores
    protected function esSuperAdminSesion()
    {
        return $this->idAdminSesion() > 0 && ($_SESSION['superAdmin'] ?? false) === true;
    }

    //comprueba que la sesion sea de un administrador; si no, carga acceso denegado
    protected function requiereAdmin()
    {
        if ($this->idAdminSesion() <= 0) {
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
            $this->vista = __DIR__ . "/../vista/v-acceso-denegado.php";
            return false;
        }
        return true;
    }
}
