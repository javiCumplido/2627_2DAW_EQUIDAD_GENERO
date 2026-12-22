<?php

require_once __DIR__ . "/../config/configdb.php";
require_once __DIR__ . "/../modelo/M_Sala.php";
require_once __DIR__ . "/../modelo/M_Cartas.php";
require_once __DIR__ . "/../modelo/M_Usuario.php";
require_once __DIR__ . "/../modelo/M_PartidasPersonalizadas.php";

class C_Juego
{
    public $vista;
    private $modeloCartas;
    private $modeloUsuario;
    private $modeloSala;
    private $modeloPartidas;

    function __construct()
    {
        $this->modeloCartas = new M_Cartas();
        $this->modeloUsuario = new M_Usuario();
        $this->modeloSala = new M_Sala();
        $this->modeloPartidas = new M_PartidasPersonalizadas();
    }

    function inicio()
    {
        $this->vista = __DIR__ . "/../vista/v_mostrarJuego.php";
        $idSala = isset($_GET['idSala']) ? (int) $_GET['idSala'] : 0;
        $sala = $idSala > 0 ? $this->modeloSala->obtenerSalaPorId($idSala) : false;

        if ($idSala <= 0) {
            unset($_SESSION['idPartidaHistorial']);
} else {
            // si el jugador tiene una partida a medias en esa sala, se recuerda para cerrarla al terminar
            $idJugador = ($_SESSION['admin'] ?? false) === true ? 0 : (int) ($_SESSION['id'] ?? 0);
            $pendiente = $idJugador > 0 ? $this->modeloSala->buscarHistorialPendiente($idJugador, $idSala) : false;
            if ($pendiente) {
                $_SESSION['idPartidaHistorial'] = $pendiente;
            }
        }

        return [
            'idSala' => $sala ? $idSala : 0,
            'dificultadNombre' => $sala ? ($sala['dificultad'] ?? 'Normal') : '',
        ];
    }

    function cargarPartida()
    {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        try {
            $idSala         = isset($_GET['idSala']) ? (int) $_GET['idSala'] : 0;
            $idCategoria    = isset($_GET['idCategoria']) ? (int) $_GET['idCategoria'] : 1;
            $idDificultad   = isset($_GET['idDificultad']) ? (int) $_GET['idDificultad'] : 2;
            $parejasPedidas = isset($_GET['parejas']) ? (int) $_GET['parejas'] : 0;
            $tiempoPedido   = isset($_GET['tiempo']) ? (int) $_GET['tiempo'] : 0;

            if ($idSala > 0) {
                $idJugador = (int) ($_SESSION['id'] ?? 0);
                $esJugador = (($_SESSION['admin'] ?? true) !== true) && $idJugador > 0;
                if (!$esJugador) {
                    http_response_code(403);
                    echo json_encode(['ok' => false, 'error' => 'No tienes acceso a esta sala'], JSON_UNESCAPED_UNICODE);
                    exit;
                }

                // cada vez que se entra al tablero de una sala se abre una partida nueva en su historial,
                // que se cierra con el resultado cuando el jugador la termina
                $pendiente = $this->modeloSala->buscarHistorialPendiente($idJugador, $idSala);
                if ($pendiente) {
                    $_SESSION['idPartidaHistorial'] = $pendiente;
                } else {
                    $abierta = $this->modeloSala->abrirPartidaEnSala($idJugador, $idSala);
                    if (!$abierta) {
                        http_response_code(500);
                        echo json_encode(['ok' => false, 'error' => 'No se pudo abrir la partida en la sala: ' . $this->modeloSala->error], JSON_UNESCAPED_UNICODE);
                        exit;
                    }
                    $_SESSION['idPartidaHistorial'] = $abierta['idPartida'];
                }

                $sala = $this->modeloSala->obtenerSalaPorId($idSala);
                $cartasSala = $sala ? $this->modeloSala->listarCartasSala($idSala) : false;
                if (!$sala || !$cartasSala) {
                    http_response_code(404);
                    echo json_encode(['ok' => false, 'error' => 'No se pudieron cargar las cartas de la sala'], JSON_UNESCAPED_UNICODE);
                    exit;
                }

                $mazo = [];
                foreach ($cartasSala as $fila) {
                    $mazo[] = [
                        'idCarta' => (int) $fila['id_carta'],
                        'tipo'    => 'normal',
                        'nombre'  => $fila['nombre'] ?? '',
                        'mensaje' => $fila['mensaje'] ?? '',
                        'foto'    => $fila['foto'] ?? '',
                    ];
                    $mazo[] = [
                        'idCarta' => (int) $fila['id_carta'],
                        'tipo'    => 'opuesta',
                        'nombre'  => $fila['nombreOpuesta'] ?? '',
                        'mensaje' => $fila['mensajeOpuesta'] ?? '',
                        'foto'    => $fila['fotoOpuesta'] ?? '',
                    ];
                }
                shuffle($mazo);

                echo json_encode([
                    'ok'               => true,
                    'dificultadNombre' => $sala['dificultad'] ?? 'Normal',
                    'tiempo'           => (int) ($sala['tiempo'] ?? 120),
                    'cartas'           => $mazo,
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            $resDif = $this->modeloPartidas->obtenerDificultad($idDificultad) ?: [];

            $dificultadNombre = $resDif['nombre'] ?? 'Normal';
            $totalCartas = $parejasPedidas > 0 ? $parejasPedidas * 2 : (int) ($resDif['cuadricula'] ?? 12);
            $numParejas  = max(1, (int) floor($totalCartas / 2));
            $tiempo      = $tiempoPedido > 0 ? $tiempoPedido : (int) ($resDif['tiempo'] ?? 120);

            // parejas de cartas con su opuesta, elegidas al azar entre las de la categoria
            $parejas = $this->modeloCartas->cartasCategoria($idCategoria) ?: [];
            shuffle($parejas);
            foreach (array_slice($parejas, 0, $numParejas) as $fila) {
                $mazo[] = [
                    'idCarta' => (int) $fila['id_carta'],
                    'tipo'    => 'normal',
                    'nombre'  => $fila['nombre'],
                    'mensaje' => $fila['mensaje'],
                    'foto'    => $fila['foto'],
                ];
                $mazo[] = [
                    'idCarta' => (int) $fila['id_carta'],
                    'tipo'    => 'opuesta',
                    'nombre'  => $fila['nombreCartaOpuesta'],
                    'mensaje' => $fila['mensajeCartaOpuesta'],
                    'foto'    => $fila['fotoCartaOpuesta'],
                ];
            }

            shuffle($mazo);

            echo json_encode([
                'ok'               => true,
                'dificultadNombre' => $dificultadNombre,
                'tiempo'           => $tiempo,
                'cartas'           => $mazo,
            ], JSON_UNESCAPED_UNICODE);
            exit;
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    function guardarPuntuacion()
    {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        try {
            $parejas        = isset($_POST['parejas']) ? (int) $_POST['parejas'] : 0;
            $victoria       = isset($_POST['victoria']) ? (int) $_POST['victoria'] : 0;
            $tiempoRestante = isset($_POST['tiempoRestante']) ? (int) $_POST['tiempoRestante'] : -1;
            $fallos         = isset($_POST['fallos']) ? (int) $_POST['fallos'] : -1;
            $idUsuario      = $_SESSION['idUsuario'] ?? $_SESSION['idJugador'] ?? $_SESSION['id'] ?? null;
            $nickname       = $_SESSION['nickname'] ?? null;

            if (!$idUsuario && !$nickname) {
                echo json_encode(['ok' => false, 'mensaje' => 'Usuario no identificado']);
                exit;
            }

            $dificultad = $this->dificultadDeLaPartida();
            if (!$dificultad) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'error' => 'No se conoce la dificultad de la partida']);
                exit;
            }

            $maxParejas = (int) floor(((int) $dificultad['cuadricula']) / 2);
            // una derrota sin parejas tambien es una partida terminada y se guarda con 0 puntos
            $fueraDeRango = $parejas < 0 || $parejas > $maxParejas
                || $tiempoRestante < 0 || $tiempoRestante > (int) $dificultad['tiempo']
                || $fallos < 0
                || !in_array($victoria, [0, 1], true)
                || ($victoria === 1 && $parejas !== $maxParejas);

            if ($fueraDeRango) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'error' => 'Los datos de la partida no son validos']);
                exit;
            }

            $puntos = $parejas * 100 + ($victoria === 1 ? $tiempoRestante * 5 : 0);

            // si hay una partida a medias en una sala, se cierra esa; si ya estaba terminada, se guarda una fila nueva
            $enSala = isset($_SESSION['idPartidaHistorial']) && is_numeric($_SESSION['idPartidaHistorial']);
            $actualizada = false;
            if ($enSala) {
                $actualizada = $this->modeloSala->terminarPartida(
                    (int) $_SESSION['idPartidaHistorial'],
                    (int) ($idUsuario ?? 0),
                    $puntos,
                    $tiempoRestante,
                    $fallos
                );
                // la partida ya no puede cerrarse otra vez: una partida nueva no reutiliza ese registro
                unset($_SESSION['idPartidaHistorial']);
            }

            // si no hay id en la sesion, se busca el jugador por su nickname
            if (!$idUsuario) {
                $idUsuario = (int) (($this->modeloUsuario->buscarUsuario($nickname))['id'] ?? 0);
            }

            // una partida suelta (sin sala) se guarda tambien en el historial, con la sala a NULL
            if (!$actualizada && $idUsuario > 0) {
                $idHistorial = $this->modeloSala->crearHistorialSuelto(
                    (int) $idUsuario,
                    (int) ($_POST['categoria'] ?? 0),
                    (int) $dificultad['id_dificultad'],
                    (int) $dificultad['tiempo'],
                    $puntos,
                    $tiempoRestante,
$fallos,
                    (int) ($_POST['idSala'] ?? 0) > 0 ? (int) $_POST['idSala'] : null
                );
                if ($idHistorial === false) {
                    http_response_code(400);
                    echo json_encode(['ok' => false, 'error' => 'No se pudo guardar la partida: ' . $this->modeloSala->error]);
                    exit;
                }
            }
            $ok = $idUsuario > 0 && $this->modeloUsuario->sumarPuntos((int) $idUsuario, $puntos);

            echo json_encode(['ok' => $ok]);
            exit;
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
            exit;
        }
    }

    private function dificultadDeLaPartida()
    {
        if (isset($_SESSION['idPartidaHistorial']) && is_numeric($_SESSION['idPartidaHistorial'])) {
            $dificultad = $this->modeloSala->obtenerDificultadDeHistorial(
                (int) $_SESSION['idPartidaHistorial'],
                (int) ($_SESSION['id'] ?? 0)
            );
            if ($dificultad) {
                return $dificultad;
            }
        }

        // si la partida viene de una sala, su dificultad manda
        $idSala = (int) ($_POST['idSala'] ?? 0);
        if ($idSala > 0) {
            $sala = $this->modeloSala->obtenerSalaPorId($idSala);
            if ($sala && (int) $sala['id_dificultad'] > 0) {
                $dificultad = $this->modeloPartidas->obtenerDificultad((int) $sala['id_dificultad']);
                if ($dificultad) {
                    return $dificultad;
                }
            }
        }

        $idDificultad = (int) ($_POST['dificultad'] ?? 0);
        return $idDificultad > 0 ? $this->modeloPartidas->obtenerDificultad($idDificultad) : false;
    }
}