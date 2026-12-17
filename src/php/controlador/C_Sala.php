<?php

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

        require_once __DIR__ . "/../modelo/M_Sala.php";
        require_once __DIR__ . "/../modelo/M_Cartas.php";

    class C_Sala
    {
        private $modeloSala;
        private $modeloCartas;
        public $vista;

        //instancia los modelos de sala y cartas al cargar el controlador
        function __construct()
        {
            $this->modeloSala = new M_Sala();
            $this->modeloCartas = new M_Cartas();
        }

        //obtiene las salas creadas por el administrador conectado y carga la vista
        public function listarSalas()
        {
            $idAdmin = 0;
            if (isset($_SESSION['id'])) {
                $idAdmin = (int)$_SESSION['id'];
            } elseif (isset($_SESSION['idUsuario'])) {
                $idAdmin = (int)$_SESSION['idUsuario'];
            }

            if ($idAdmin <= 0) {
                echo "No se ha detectado sesión iniciada. Vuelve a iniciar sesión.";
                return;
            }

                $salas = $this->modeloSala->listarSalasPorAdmin($idAdmin);

            if ($salas === false) {
                echo "Error al cargar las salas: " . $this->modeloSala->error;
                return;
            }

            $this->vista = __DIR__ . "/../vista/v_listarSalas.php";

            return [
                'salas' => $salas ? $salas : []
            ];
        }

        //elimina una sala a partir del id recibido por la url
        function borrarSala()
        {

            if (isset($_GET['id'])) {
                $idSala = $_GET['id'];

                if ($idSala != "") {
                    $modelo = new M_Sala();
                    $resultado = $modelo->borrarSala($idSala);

                    // if ($resultado) {
                    //     echo "Sala borrada correctamente";
                    //     echo "</br>";
                    //     echo "<a href='index.php?controlador=C_Sala&metodo=listarSalas'>Volver</a>";
                    // } else {
                    //     echo "<br/>";
                    //     echo "<a href='index.php?controlador=C_Sala&metodo=listarSalas'>Volver</a>";
                    // }
                } else {
                    echo "No se ha introducido ningun dato";
                    echo "<br/>";
                    echo "<a href='index.php?controlador=C_Sala&metodo=listarSalas'>Volver</a>";
                }
            }
        }

        //carga dificultades y categorias para abrir el formulario de crear sala
        public function mostrarCrearSala()
        {
            $this->vista = __DIR__ . "/../vista/v_crearSala.php";
            $dificultades = $this->modeloSala->listarDificultades();
            $categorias = $this->modeloCartas->listarCategorias();

            return [
            'dificultades' => $dificultades,
            'categorias' => $categorias
            ];
        }

        //carga la vista del perfil de usuario
        // public function mostrarPerfil()
        // {
        //     $this->vista = __DIR__ . "/../vista/v_perfil.php";

        //     return [];
        // }

        //carga la vista temporal del juego en html
        public function mostrarJuegoTemporal()
        {

            $this->vista = __DIR__ . "/../vista/juego.html";

            return [];
        }

        //muestra las cartas de la categoria elegida y fija el maximo segun la dificultad
        public function seleccionarCartas()
        {
            if (!isset($_POST['idDificultad']) || !isset($_POST['idCategoria']) || empty($_POST['idDificultad']) || empty($_POST['idCategoria'])) {
                echo "Debes seleccionar una dificultad y una categoría.";
                return;
            }

            $idDificultad = (int)$_POST['idDificultad'];
            $idCategoria = (int)$_POST['idCategoria'];

            $maxCartas = 4;
            if ($idDificultad === 2) {
                $maxCartas = 6;
            } elseif ($idDificultad === 3) {
                $maxCartas = 8;
            }

            $cartas = $this->modeloSala->listarCartasPorCategoria($idCategoria);

            if ($cartas === false) {
                echo "Error al cargar las cartas: " . $this->modeloSala->error;
                return;
            }

            $this->vista = __DIR__ . "/../vista/v_seleccionarCartas.php";

            return [
            'idDificultad' => $idDificultad,
            'idCategoria' => $idCategoria,
            'maxCartas' => $maxCartas,
            'cartas' => $cartas
            ];
        }

        //valida las cartas elegidas, genera un codigo aleatorio y guarda la sala nueva
        public function guardarSala()
        {
            if (!isset($_POST['idDificultad']) || !isset($_POST['idCategoria']) || !isset($_POST['cartas']) || empty($_POST['cartas'])) {
                echo "Debes seleccionar las cartas para poder crear la sala.";
                echo "<br><a href='index.php?controlador=C_Sala&metodo=mostrarCrearSala'>Volver</a>";
                return;
            }

            $idDificultad = (int)$_POST['idDificultad'];
            $idCategoria = (int)$_POST['idCategoria'];
            $cartasSeleccionadas = $_POST['cartas'];

            $maxCartas = 4;
            if ($idDificultad === 2) {
                $maxCartas = 6;
            } elseif ($idDificultad === 3) {
                $maxCartas = 8;
            }

            if (count($cartasSeleccionadas) !== $maxCartas) {
                echo "Para esta dificultad debes seleccionar exactamente " . $maxCartas . " cartas.";
                echo "<br><a href='index.php?controlador=C_Sala&metodo=mostrarCrearSala'>Volver</a>";
                return;
            }

            // lee el id tanto si el login lo guardo en 'id' como en 'idUsuario'
            $idAdmin = 0;
            if (isset($_SESSION['id'])) {
                $idAdmin = (int)$_SESSION['id'];
            } elseif (isset($_SESSION['idUsuario'])) {
                $idAdmin = (int)$_SESSION['idUsuario'];
            }

            if ($idAdmin <= 0) {
                echo "No se ha detectado sesión de profesor iniciada. Vuelve a iniciar sesión.";
                echo "<pre>";
                print_r($_SESSION);
                echo "</pre>";
                return;
            }

            $codigo = strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
            $idSala = $this->modeloSala->guardarSala($codigo, $idAdmin, $idDificultad, $idCategoria, $cartasSeleccionadas);

            if ($idSala) {
                header("Location: index.php?controlador=C_Sala&metodo=mostrarLobby&idSala=" . $idSala);
                exit();
            } else {
                echo "Error al guardar la sala: " . $this->modeloSala->error;
                echo "<br>idAdmin usado: " . $idAdmin . " | idDificultad: " . $idDificultad . " | idCategoria: " . $idCategoria;
            }
        }

        //carga la sala de espera del profesor con los datos de la sala y sus jugadores
        public function mostrarLobby()
        {
            $idSala = isset($_GET['idSala']) ? (int)$_GET['idSala'] : 0;

            if ($idSala <= 0) {
                echo "Sala no válida.";
                return;
            }

            $sala = $this->modeloSala->obtenerSalaPorId($idSala);

            if (!$sala) {
                echo "La sala no existe.";
                return;
            }

            $jugadores = $this->modeloSala->listarJugadoresSala($idSala);
            $this->vista = __DIR__ . "/../vista/v_lobby.php";

            return [
            'sala' => $sala,
            'jugadores' => $jugadores ? $jugadores : []
            ];
        }

        //muestra el formulario para que el alumno meta el codigo y el nombre de grupo
        public function mostrarUnirseSala()
        {
            $this->vista = __DIR__ . "/../vista/v_unirseSala.php";
            return [];
        }

        //busca la sala por codigo y registra al alumno conectado en ella
        public function unirseSala()
        {
            if (!isset($_POST['codigo']) || empty(trim($_POST['codigo'])) || !isset($_POST['nombreGrupo']) || empty(trim($_POST['nombreGrupo']))) {
                echo "Debes escribir el código de la sala y el nombre de tu grupo.";
                echo "<br><a href='index.php?controlador=C_Sala&metodo=mostrarUnirseSala'>Volver</a>";
                return;
            }

            $codigo = strtoupper(trim($_POST['codigo']));
            $nombreGrupo = trim($_POST['nombreGrupo']);
            $sala = $this->modeloSala->buscarSalaPorCodigo($codigo);

            if (!$sala) {
                echo "No existe ninguna sala disponible con ese código.";
                echo "<br><a href='index.php?controlador=C_Sala&metodo=mostrarUnirseSala'>Volver</a>";
                return;
            }

            $idJugador = 0;
            if (isset($_SESSION['id'])) {
                $idJugador = (int)$_SESSION['id'];
            } elseif (isset($_SESSION['idUsuario'])) {
                $idJugador = (int)$_SESSION['idUsuario'];
            }

            if ($idJugador <= 0) {
                echo "No se ha detectado sesión de alumno iniciada. Vuelve a iniciar sesión.";
                return;
            }

            $idSala = (int)$sala['idSala'];

            if ($this->modeloSala->unirJugadorSala($idJugador, $idSala, $nombreGrupo)) {
                header("Location: index.php?controlador=C_Sala&metodo=mostrarEsperaAlumno&idSala=" . $idSala);
                exit();
            } else {
                echo "No se pudo unir a la sala: " . $this->modeloSala->error;
            }
        }

        //abre la pantalla de espera del alumno hasta que el profesor empiece la partida
        public function mostrarEsperaAlumno()
        {
            $idSala = isset($_GET['idSala']) ? (int)$_GET['idSala'] : 0;

            if ($idSala <= 0) {
                echo "Sala no válida.";
                return;
            }

            $sala = $this->modeloSala->obtenerSalaPorId($idSala);

            if (!$sala) {
                echo "La sala no existe.";
                return;
            }

            $this->vista = __DIR__ . "/../vista/v_esperaAlumno.php";

            return [
            'sala' => $sala
            ];
        }

        //devuelve en json el estado de la sala y los jugadores conectados para ir actualizando la pantalla
        public function obtenerEstadoLobby()
        {
            $idSala = isset($_GET['idSala']) ? (int)$_GET['idSala'] : 0;

            $sala = $this->modeloSala->obtenerSalaPorId($idSala);
            $jugadores = $this->modeloSala->listarJugadoresSala($idSala);

            header('Content-Type: application/json');
            echo json_encode([
            'estado' => $sala ? $sala['estado'] : null,
            'jugadores' => $jugadores ? $jugadores : []
            ]);
            exit();
        }

        //comprueba si hay grupos conectados y cambia el estado de la sala a JUGANDO
        public function iniciarPartida()
        {
            $idSala = isset($_POST['idSala']) ? (int)$_POST['idSala'] : 0;

            if ($idSala <= 0) {
                echo "Sala no válida.";
                return;
            }

            $jugadores = $this->modeloSala->listarJugadoresSala($idSala);
            if (empty($jugadores)) {
                echo "Debe haber al menos un grupo conectado para iniciar la partida.";
                echo "<br><a href='index.php?controlador=C_Sala&metodo=mostrarLobby&idSala=" . $idSala . "'>Volver al lobby</a>";
                return;
            }

            if ($this->modeloSala->cambiarEstadoSala($idSala, 'JUGANDO')) {
                header("Location: index.php?controlador=C_Sala&metodo=mostrarSeguimiento&idSala=" . $idSala);
                exit();
            } else {
                echo "Error al iniciar la partida: " . $this->modeloSala->error;
            }
        }

        //muestra el panel de seguimiento del profesor con la informacion de la sala y los grupos
        public function mostrarSeguimiento()
        {
            $idSala = isset($_GET['idSala']) ? (int)$_GET['idSala'] : 0;

            if ($idSala <= 0) {
                echo "Sala no válida.";
                return;
            }

            $sala = $this->modeloSala->obtenerSalaPorId($idSala);
            $jugadores = $this->modeloSala->listarJugadoresSala($idSala);

            if (!$sala) {
                echo "La sala no existe.";
                return;
            }

            $this->vista = __DIR__ . "/../vista/v_seguimientoProfesor.php";

            return [
            'sala' => $sala,
            'jugadores' => $jugadores ? $jugadores : []
            ];
        }

        //cambia el estado de la sala a FINALIZADA y vuelve a la vista de seguimiento
        public function finalizarPartida()
        {
            $idSala = isset($_POST['idSala']) ? (int)$_POST['idSala'] : 0;

            if ($idSala <= 0) {
                echo "Sala no válida.";
                return;
            }

            if ($this->modeloSala->cambiarEstadoSala($idSala, 'FINALIZADA')) {
                header("Location: index.php?controlador=C_Sala&metodo=mostrarSeguimiento&idSala=" . $idSala);
                exit();
            } else {
                echo "Error al finalizar la partida: " . $this->modeloSala->error;
            }
        }
    }
?>