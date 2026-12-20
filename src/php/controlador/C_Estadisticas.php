<?php

    require_once __DIR__ . "/../modelo/M_Sala.php";

    //estadisticas de grupos (salas) para administradores: ranking de una sala y mejor resultado de cada sala
    class C_Estadisticas
    {
        private $modelo;
        public $vista;

        public function __construct()
        {
            $this->modelo = new M_Sala();
        }

        //id del admin conectado, o 0 si no hay sesion de admin
        private function idAdminSesion()
        {
            if (($_SESSION['admin'] ?? false) !== true) {
                return 0;
            }
            return (int) ($_SESSION['id'] ?? 0);
        }

        private function esSuperAdminSesion()
        {
            return $this->idAdminSesion() > 0 && ($_SESSION['superAdmin'] ?? false) === true;
        }

        //comprueba que la sesion sea de un administrador; si no, carga acceso denegado
        private function requiereAdmin()
        {
            if ($this->idAdminSesion() <= 0) {
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
                $this->vista = __DIR__ . "/../vista/v_accesoDenegado.php";
                return false;
            }
            return true;
        }

        //muestra las dos estadisticas: ranking de la sala elegida (idSala por get, por defecto la ultima) y el mejor resultado de cada sala
        public function mostrarEstadisticasGrupos()
        {
            if (!$this->requiereAdmin()) {
                return;
            }

            $esSuperAdmin = $this->esSuperAdminSesion();
            $salas = $this->modelo->listarSalasPorAdmin($this->idAdminSesion(), 0, $esSuperAdmin) ?: [];

            //la sala a ranking: la pedida por get si esta entre las del admin, o la mas reciente
            $idSala = (int) ($_GET['idSala'] ?? 0);
            $salaElegida = null;
            foreach ($salas as $sala) {
                if ((int) $sala['idSala'] === $idSala) {
                    $salaElegida = $sala;
                    break;
                }
            }
            if ($salaElegida === null && $salas) {
                $salaElegida = $salas[0];
            }

            $this->vista = __DIR__ . "/../vista/v_estadisticasGrupos.php";

            return [
                'esSuperAdmin' => $esSuperAdmin,
                'salas' => $salas,
                'salaElegida' => $salaElegida,
                'ranking' => $salaElegida ? ($this->modelo->listarRankingSala((int) $salaElegida['idSala']) ?: []) : [],
                'mejores' => $this->modelo->listarMejoresPorSala($this->idAdminSesion(), $esSuperAdmin) ?: [],
            ];
        }
    }
