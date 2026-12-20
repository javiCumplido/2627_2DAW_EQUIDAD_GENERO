<?php

    require_once __DIR__ . "/../modelo/M_Sala.php";

    class C_Sala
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

        //id del admin conectado, o 0 si no hay sesion de admin
        private function idAdminSesion()
        {
            if (($_SESSION['admin'] ?? false) !== true) {
                return 0;
            }
            return (int) ($_SESSION['id'] ?? 0);
        }

        //id del jugador conectado, o 0 si no hay sesion de jugador
        private function idJugadorSesion()
        {
            if (($_SESSION['admin'] ?? false) === true) {
                return 0;
            }
            return (int) ($_SESSION['id'] ?? 0);
        }

        //el superadmin gestiona las salas de todas las partidas
        private function esSuperAdminSesion()
        {
            return $this->idAdminSesion() > 0 && ($_SESSION['superAdmin'] ?? false) === true;
        }

        //comprueba que la sesion sea de un administrador; si no, carga acceso denegado
        private function requiereAdmin()
        {
            if ($this->idAdminSesion() <= 0) {
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
                $this->vista = __DIR__ . "/../vista/v-acceso-denegado.php";
                return false;
            }
            return true;
        }

        //url de la pagina de salas de una partida
        private function urlSalas($idPartida)
        {
            return "index.php?controlador=C_Sala&metodo=listarSalas&idPartida=" . (int) $idPartida;
        }
        /**
         * lista las salas de una partida del admin (idPartida por get) y la partida para poder añadirle una sala nueva.
         * @return array
         */
        public function listarSalas()
        {
            if (!$this->requiereAdmin()) {
                return;
            }

            $idPartida = (int) ($_GET['idPartida'] ?? 0);
            $partida = $idPartida > 0 ? $this->modelo->obtenerPartidaDeAdmin($idPartida, $this->idAdminSesion(), $this->esSuperAdminSesion()) : false;

            if (!$partida) {
                $_SESSION["error"] = "La partida no existe o no pertenece a este administrador";
                $_SESSION["urlVolver"] = "index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarListarPartidasPersonalizadas";
                $this->vista = __DIR__ . "/../vista/v-error.php";
                return;
            }

            $this->vista = __DIR__ . "/../vista/v-listar-salas.php";

            return [
                'partida' => $partida,
                'salas' => $this->modelo->listarSalasPorAdmin($this->idAdminSesion(), $idPartida, $this->esSuperAdminSesion()) ?: [],
            ];
        }
        /**
         * crea una sala con codigo unico para una partida del admin.
         * @return void
         */
        public function crearSala()
        {
            if (!$this->requiereAdmin()) {
                return;
            }

            $idPartida = (int) ($_POST['idPartida'] ?? 0);
            $_SESSION["urlVolver"] = $this->urlSalas($idPartida);
            $idSala = $idPartida > 0 ? $this->modelo->crearSala($idPartida, $this->idAdminSesion(), $this->esSuperAdminSesion()) : false;

            if ($idSala) {
                $sala = $this->modelo->obtenerSalaPorId($idSala);
                $_SESSION["urlDestino"] = $this->urlSalas($idPartida);
                $_SESSION["mensaje"] = "Sala creada con el código " . $sala['codigo'];
                $this->vista = __DIR__ . "/../vista/v-correcto.php";
            } else {
                $_SESSION["error"] = "Error al crear la sala" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                $this->vista = __DIR__ . "/../vista/v-error.php";
            }
        }
        /**
         * borra una sala del admin a partir del id recibido por post.
         * @return void
         */
        public function borrarSala()
        {
            if (!$this->requiereAdmin()) {
                return;
            }

            $idSala = (int) ($_POST['idSala'] ?? 0);
            $sala = $idSala > 0 ? $this->modelo->obtenerSalaPorId($idSala) : false;
            $esSuperAdmin = $this->esSuperAdminSesion();
            $idPartida = $sala && ($esSuperAdmin || (int) $sala['id_admin'] === $this->idAdminSesion()) ? (int) $sala['id_partida_personalizada'] : 0;
            $_SESSION["urlVolver"] = $idPartida > 0 ? $this->urlSalas($idPartida) : "index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarListarPartidasPersonalizadas";

            if ($idSala > 0 && $this->modelo->borrarSala($idSala, $this->idAdminSesion(), $this->esSuperAdminSesion())) {
                $_SESSION["urlDestino"] = $this->urlSalas($idPartida);
                $_SESSION["mensaje"] = "Sala eliminada correctamente";
                $this->vista = __DIR__ . "/../vista/v-correcto.php";
            } else {
                $_SESSION["error"] = "Error al borrar la sala";
                $this->vista = __DIR__ . "/../vista/v-error.php";
            }
        }
        /**
         * muestra el formulario para que el alumno meta el codigo de la sala.
         * @return void
         */
        public function mostrarUnirseSala()
        {
            if ($this->idJugadorSesion() <= 0) {
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador";
                $this->vista = __DIR__ . "/../vista/v-acceso-denegado.php";
                return;
            }

            $this->vista = __DIR__ . "/../vista/v-unirse-sala.php";
        }
        /**
         * busca la sala por codigo, registra al jugador en su historial y le manda directo al tablero.
         * @return void
         */
        public function unirseSala()
        {
            if ($this->idJugadorSesion() <= 0) {
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador";
                $this->vista = __DIR__ . "/../vista/v-acceso-denegado.php";
                return;
            }

            $_SESSION["urlVolver"] = "index.php?controlador=C_Sala&metodo=mostrarUnirseSala";
            $codigo = strtoupper(trim($_POST['codigo'] ?? ''));

            if ($codigo === '') {
                $_SESSION["error"] = "Debes escribir el código de la sala";
                $this->vista = __DIR__ . "/../vista/v-error.php";
                return;
            }

            $sala = $this->modelo->buscarSalaPorCodigo($codigo);
            if (!$sala) {
                $_SESSION["error"] = "No existe ninguna sala con ese código";
                $this->vista = __DIR__ . "/../vista/v-error.php";
                return;
            }

            $registro = $this->modelo->registrarJugadorEnSala($this->idJugadorSesion(), (int) $sala['id_sala']);

            if ($registro === false) {
                $_SESSION["error"] = "No se pudo unir a la sala" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                $this->vista = __DIR__ . "/../vista/v-error.php";
                return;
            }

            if ($registro['estado'] === 'TERMINADA') {
                $_SESSION["error"] = "Ya has jugado esta sala";
                $this->vista = __DIR__ . "/../vista/v-error.php";
                return;
            }

            //la partida del historial queda en PAUSADA hasta que el jugador la termine en el tablero
            $_SESSION['idPartidaHistorial'] = $registro['idPartida'];
            // Pasamos la categoría y dificultad de la partida para que el juego cargue las cartas correctas
            header("Location: index.php?controlador=C_Juego&metodo=inicio&idSala=" . (int) $sala['id_sala'] . "&idCategoria=" . (int) $sala['id_categoria'] . "&idDificultad=" . (int) $sala['id_dificultad']);
            exit();
        }
        /**
         * muestra el seguimiento de una sala del admin: cada jugador con su estado y resultados.
         * @return array
         */
        public function mostrarSeguimiento()
        {
            if (!$this->requiereAdmin()) {
                return;
            }

            $idSala = (int) ($_GET['idSala'] ?? 0);
            $sala = $idSala > 0 ? $this->modelo->obtenerSalaPorId($idSala) : false;

            if (!$sala || !($this->esSuperAdminSesion() || (int) $sala['id_admin'] === $this->idAdminSesion())) {
                $_SESSION["error"] = "La sala no existe o no pertenece a este administrador";
                $_SESSION["urlVolver"] = "index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarListarPartidasPersonalizadas";
                $this->vista = __DIR__ . "/../vista/v-error.php";
                return;
            }

            $this->vista = __DIR__ . "/../vista/v-seguimiento-profesor.php";

            return [
                'sala' => $sala,
                'historial' => $this->modelo->listarHistorialSala($idSala) ?: [],
            ];
        }
    }
