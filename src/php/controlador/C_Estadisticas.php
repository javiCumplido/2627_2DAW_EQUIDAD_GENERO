<?php
    // estadisticas de grupo: ranking de una sala y mejor resultado de cada sala
    require_once __DIR__ . "/../modelo/M_Sala.php";

    class C_Estadisticas
    {
        public $vista;
        private $modelo;

        public function __construct()
        {
            $this->modelo = new M_Sala();
        }

    // id del jugador conectado, o 0 si no tiene sesion de jugador
        private function idJugadorSesion()
        {
            if (($_SESSION['admin'] ?? false) === true) {
                return 0;
            }
            return (int) ($_SESSION['id'] ?? 0);
        }

        // sin sesion se ven todas las salas; con sesion, las del jugador y su puesto en cada una
        public function mostrarEstadisticasGrupos()
        {
            if (($_SESSION['admin'] ?? false) === true) {
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
                $this->vista = __DIR__ . "/../vista/v_accesoDenegado.php";
                return;
            }

            $idJugador = $this->idJugadorSesion();
            $salas = $idJugador > 0 ? ($this->modelo->listarSalasDeJugador($idJugador) ?: []) : ($this->modelo->listarSalasPorAdmin(0, 0, true) ?: []);
            // la consulta publica trae el nombre de la sala y no el de su partida; la vista usa el de la partida
            $salas = array_map(fn ($s) => array_merge($s, ['nombrePartida' => $s['nombrePartida'] ?? $s['nombre']]), $salas);
            $resultados = $idJugador > 0 ? ($this->modelo->listarResultadosPorSala($idJugador) ?: []) : [];

            // la sala a ranking: la pedida por get si esta entre las del jugador, o la mas reciente
            $idSala = (int) ($_GET['idSala'] ?? 0);
            $salaElegida = $salas[0] ?? null;
            foreach ($salas as $sala) {
                if ((int) $sala['id_sala'] === $idSala) {
                    $salaElegida = $sala;
                    break;
                }
            }

            // si la sala elegida no tiene partidas terminadas, se muestra la primera que si tenga
            $ranking = $salaElegida ? ($this->modelo->listarRankingSala((int) $salaElegida['id_sala']) ?: []) : [];
            if (!$ranking) {
                foreach ($salas as $sala) {
                    $ranking = $this->modelo->listarRankingSala((int) $sala['id_sala']) ?: [];
                    if ($ranking) {
                        $salaElegida = $sala;
                        break;
                    }
                }
            }

            $this->vista = __DIR__ . "/../vista/v_estadisticasGrupos.php";

            return [
                'estaLogueado' => $idJugador > 0,
                'salas' => $salas,
                'salaElegida' => $salaElegida,
                'ranking' => $ranking,
                'mejores' => $this->modelo->listarMejoresPorSala($idJugador) ?: [],
                'resumen' => [
                    'salas' => count($salas),
                    'partidas' => count(array_unique(array_map(fn ($s) => (int) ($s['id_partida_personalizada'] ?? $s['idPartidaPersonalizada']), $salas))),
                    'victorias' => count(array_filter($resultados, fn ($r) => $r['estado'] === 'TERMINADA' && (int) $r['puesto'] === 1)),
                ],
            ];
        }
    }
