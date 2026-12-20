<?php

require_once __DIR__ . "/../config/configdb.php";
require_once __DIR__ . "/../modelo/M_Sala.php";
require_once __DIR__ . "/../modelo/M_PartidasPersonalizadas.php";

class C_Juego
{
    public $vista;
    private $db;
    private $modeloSala;
    private $modeloPartidas;

    function __construct()
    {
        $this->db = new Conexion();
        $this->modeloSala = new M_Sala();
        $this->modeloPartidas = new M_PartidasPersonalizadas();
    }

    // carga la vista principal del tablero de juego; si llega idSala, la vista muestra la dificultad de esa sala
    function inicio()
    {
        $this->vista = __DIR__ . "/../vista/v-mostrar-juego.php";
        $idSala = isset($_GET['idSala']) ? (int) $_GET['idSala'] : 0;
        $sala = $idSala > 0 ? $this->modeloSala->obtenerSalaPorId($idSala) : false;

        //fuera de una sala no hay historial pendiente: un juego suelto no debe tocar el de una sala anterior
        if ($idSala <= 0) {
            unset($_SESSION['idPartidaHistorial']);
        }

        return [
            'idSala' => $sala ? $idSala : 0,
            'dificultadNombre' => $sala ? ($sala['dificultad'] ?? 'Normal') : '',
        ];
    }

    // devuelve en JSON las cartas mezcladas (normales + opuestas) para el tablero
    function cargarPartida()
    {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');

        try {
            $idSala       = isset($_GET['idSala']) ? (int) $_GET['idSala'] : 0;
            $idCategoria  = isset($_GET['idCategoria']) ? (int) $_GET['idCategoria'] : 1;
            $idDificultad = isset($_GET['idDificultad']) ? (int) $_GET['idDificultad'] : 2;
            $parejasPedidas = isset($_GET['parejas']) ? (int) $_GET['parejas'] : 0;
            $tiempoPedido   = isset($_GET['tiempo']) ? (int) $_GET['tiempo'] : 0;

            // Si se proporciona idSala, cargar las cartas de la sala en lugar de aleatorias;
            // solo para un jugador con sesion que tenga esa sala pendiente de terminar
            if ($idSala > 0) {
                $idJugador = (int) ($_SESSION['id'] ?? 0);
                $esJugador = (($_SESSION['admin'] ?? true) !== true) && $idJugador > 0;
                if (!$esJugador || !$this->modeloSala->tieneHistorialPendiente($idJugador, $idSala)) {
                    http_response_code(403);
                    echo json_encode(['ok' => false, 'error' => 'No tienes acceso a esta sala'], JSON_UNESCAPED_UNICODE);
                    exit;
                }
                $sala = $this->modeloSala->obtenerSalaPorId($idSala);
                if ($sala) {
                    $cartasSala = $this->modeloSala->listarCartasSala($idSala);
                    if ($cartasSala) {
                        $totalCartas = count($cartasSala);
                        $numParejas  = max(1, (int) floor($totalCartas / 2));
                        $dificultadNombre = $sala['dificultad'] ?? 'Normal';
                        $tiempo      = (int) ($sala['tiempo'] ?? 120);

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
                            'dificultadNombre' => $dificultadNombre,
                            'tiempo'           => $tiempo,
                            'cartas'           => $mazo
                        ], JSON_UNESCAPED_UNICODE);
                        exit;
                    }
                }
            }

            // Modo normal: cargar cartas aleatorias por categoría (compatibilidad)
            // Consultar dificultad en BD
            $sqlDif = "SELECT nombre, cuadricula, tiempo FROM Dificultad WHERE id_dificultad = ?";
            $stmtDif = $this->db->conexion->prepare($sqlDif);
            $stmtDif->bind_param("i", $idDificultad);
            $stmtDif->execute();
            $resDif = $stmtDif->get_result()->fetch_assoc();
            $stmtDif->close();

            $dificultadNombre = $resDif['nombre'] ?? 'Normal';
            $totalCartas = $parejasPedidas > 0 ? $parejasPedidas * 2 : (int) ($resDif['cuadricula'] ?? 12);
            $numParejas  = max(1, (int) floor($totalCartas / 2));
            $tiempo      = $tiempoPedido > 0 ? $tiempoPedido : (int) ($resDif['tiempo'] ?? 120);

            // Consultar cartas normales y sus opuestas de la categoría seleccionada
            $sql = "SELECT 
                        c.id_carta,
                        c.nombre AS nombreNormal,
                        c.mensaje AS mensajeNormal,
                        c.foto AS fotoNormal,
                        o.nombre AS nombreOpuesta,
                        o.mensaje AS mensajeOpuesta,
                        o.foto AS fotoOpuesta
                    FROM Carta c
                    INNER JOIN CartaOpuesta o ON o.id_carta = c.id
                    WHERE c.id_categoria = ?
                    ORDER BY RAND()
                    LIMIT ?";

            $stmt = $this->db->conexion->prepare($sql);
            $stmt->bind_param("ii", $idCategoria, $numParejas);
            $stmt->execute();
            $resultado = $stmt->get_result();

            $mazo = [];
            while ($fila = $resultado->fetch_assoc()) {
                $mazo[] = [
                    'idCarta' => (int) $fila['id_carta'],
                    'tipo'    => 'normal',
                    'nombre'  => $fila['nombreNormal'],
                    'mensaje' => $fila['mensajeNormal'],
                    'foto'    => $fila['fotoNormal'],
                ];
                $mazo[] = [
                    'idCarta' => (int) $fila['id_carta'],
                    'tipo'    => 'opuesta',
                    'nombre'  => $fila['nombreOpuesta'],
                    'mensaje' => $fila['mensajeOpuesta'],
                    'foto'    => $fila['fotoOpuesta'],
                ];
            }
            $stmt->close();

            shuffle($mazo);

            echo json_encode([
                'ok'               => true,
                'dificultadNombre' => $dificultadNombre,
                'tiempo'           => $tiempo,
                'cartas'           => $mazo
            ], JSON_UNESCAPED_UNICODE);
            exit;
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode([
                'ok'    => false,
                'error' => $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    // recibe los puntos por post y se los suma al jugador actual en la base de datos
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
            // lo que dice haber conseguido el juego; los puntos se calculan aqui y no se creen los que envie
            $parejas        = isset($_POST['parejas']) ? (int) $_POST['parejas'] : 0;
            $victoria       = isset($_POST['victoria']) ? (int) $_POST['victoria'] : 0;
            $tiempoRestante = isset($_POST['tiempoRestante']) ? (int) $_POST['tiempoRestante'] : -1;
            $fallos         = isset($_POST['fallos']) ? (int) $_POST['fallos'] : -1;
            $idUsuario = $_SESSION['idUsuario'] ?? $_SESSION['idJugador'] ?? $_SESSION['id'] ?? null;
            $nickname  = $_SESSION['nickname'] ?? null;

            if (!$idUsuario && !$nickname) {
                echo json_encode([
                    'ok'      => false,
                    'mensaje' => 'Usuario no identificado'
                ]);
                exit;
            }

            // la dificultad de la partida marca hasta donde se podia llegar
            $dificultad = $this->dificultadDeLaPartida();
            if (!$dificultad) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'error' => 'No se conoce la dificultad de la partida']);
                exit;
            }

            $maxParejas = (int) floor(((int) $dificultad['cuadricula']) / 2);
            $fueraDeRango = $parejas < 1 || $parejas > $maxParejas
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

            // Actualizar también el historial de la partida si hay idPartidaHistorial en sesión
            if (isset($_SESSION['idPartidaHistorial']) && is_numeric($_SESSION['idPartidaHistorial'])) {
                $idPartidaHistorial = (int) $_SESSION['idPartidaHistorial'];
                $this->modeloSala->terminarPartida(
                    $idPartidaHistorial,
                    $idUsuario ?? 0,
                    $puntos,
                    $tiempoRestante,
                    $fallos
                );
            }

            if ($idUsuario) {
                $sql = "UPDATE Jugador SET puntuacion_total = COALESCE(puntuacion_total, 0) + ? WHERE id = ?";
                $stmt = $this->db->conexion->prepare($sql);
                $stmt->bind_param("ii", $puntos, $idUsuario);
            } else {
                $sql = "UPDATE Jugador j
                        INNER JOIN Usuario u ON j.id = u.id
                        SET j.puntuacion_total = COALESCE(j.puntuacion_total, 0) + ?
                        WHERE u.nickname = ?";
                $stmt = $this->db->conexion->prepare($sql);
                $stmt->bind_param("is", $puntos, $nickname);
            }

            $ok = $stmt->execute();
            $stmt->close();

            echo json_encode(['ok' => $ok]);
            exit;
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
            exit;
        }
    }

    // dificultad de la partida que se termina: la de su sala si juego en una, y si no la que indica el juego
    private function dificultadDeLaPartida()
    {
        if (isset($_SESSION['idPartidaHistorial']) && is_numeric($_SESSION['idPartidaHistorial'])) {
            $dificultad = $this->modeloSala->obtenerDificultadDeHistorial((int) $_SESSION['idPartidaHistorial'], (int) ($_SESSION['id'] ?? 0));
            if ($dificultad) {
                return $dificultad;
            }
        }

        $idDificultad = (int) ($_POST['dificultad'] ?? 0);

        return $idDificultad > 0 ? $this->modeloPartidas->obtenerDificultad($idDificultad) : false;
    }
}
