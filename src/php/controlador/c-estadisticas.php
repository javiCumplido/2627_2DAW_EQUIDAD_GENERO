<?php

    require_once __DIR__ . "/../modelo/m-sala.php";

    //estadisticas de grupos (salas) del jugador conectado: ranking de una sala y mejor resultado de cada sala en la que ha jugado
    class C_Estadisticas
    {
        private $modelo;
        public $vista;

        /**
         * __construct.
         * @return void
         */
        public function __construct()
        {
            $this->modelo = new M_Sala();
        }

        //id del jugador conectado, o 0 si no hay sesion de jugador
        private function idJugadorSesion()
        {
            if (($_SESSION['admin'] ?? false) === true) {
                return 0;
            }
            return (int) ($_SESSION['id'] ?? 0);
        }
        /**
         * muestra las dos estadisticas: ranking de la sala elegida (idSala por get, por defecto la ultima jugada) y el mejor resultado de cada sala.
         * @return array
         */
        public function mostrarEstadisticasGrupos()
        {
            if ($this->idJugadorSesion() <= 0) {
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador";
                $this->vista = __DIR__ . "/../vista/v-acceso-denegado.php";
                return;
            }

            $idJugador = $this->idJugadorSesion();
            $salas = $this->modelo->listarSalasDeJugador($idJugador) ?: [];
            $resultados = $this->modelo->listarResultadosPorSala($idJugador) ?: [];

            //la sala a ranking: la pedida por get si esta entre las del jugador, o la mas reciente
            $idSala = (int) ($_GET['idSala'] ?? 0);
            $salaElegida = null;
            foreach ($salas as $sala) {
                if ((int) $sala['id_sala'] === $idSala) {
                    $salaElegida = $sala;
                    break;
                }
            }
            if ($salaElegida === null && $salas) {
                $salaElegida = $salas[0];
            }

            $this->vista = __DIR__ . "/../vista/v-estadisticas-grupos.php";

            return [
                'salas' => $salas,
                'salaElegida' => $salaElegida,
                'ranking' => $salaElegida ? ($this->modelo->listarRankingSala((int) $salaElegida['id_sala']) ?: []) : [],
                'mejores' => $this->modelo->listarMejoresPorSala($idJugador) ?: [],
                'resultados' => $resultados,
                //resumen: salas en las que ha jugado, partidas distintas y salas en las que ha quedado primero
                'resumen' => [
                    'salas' => count($resultados),
                    'partidas' => count(array_unique(array_map(fn ($r) => $r['nombrePartida'], $resultados))),
                    'victorias' => count(array_filter($resultados, fn ($r) => $r['estado'] === 'TERMINADA' && (int) $r['puesto'] === 1)),
                ],
            ];
        }
    }
