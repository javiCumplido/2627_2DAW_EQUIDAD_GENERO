<?php

require_once __DIR__ . "/../config/configdb.php";
require_once __DIR__ . "/../modelo/M_Sala.php";

class C_Juego
{
    public $vista;
    private $db;
    private $modeloSala;

    function __construct()
    {
        $this->db = new Conexion();
        $this->modeloSala = new M_Sala();
    }

    // carga la vista principal del tablero de juego; si llega idSala, la vista muestra la dificultad de esa sala
    function inicio()
    {
        $this->vista = __DIR__ . "/../vista/v_mostrarJuego.php";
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
                        $tiempo      = (int) ($sala['Tiempo'] ?? 120);

                        $mazo = [];
                        foreach ($cartasSala as $fila) {
                            $mazo[] = [
                                'idCarta' => (int) $fila['idCarta'],
                                'tipo'    => 'normal',
                                'nombre'  => $fila['Nombre'] ?? '',
                                'mensaje' => $fila['Mensaje'] ?? '',
                                'foto'    => $fila['Foto'] ?? '',
                            ];
                            $mazo[] = [
                                'idCarta' => (int) $fila['idCarta'],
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
            $sqlDif = "SELECT Nombre, Cuadricula, Tiempo FROM dificultad WHERE idDificultad = ?";
            $stmtDif = $this->db->conexion->prepare($sqlDif);
            $stmtDif->bind_param("i", $idDificultad);
            $stmtDif->execute();
            $resDif = $stmtDif->get_result()->fetch_assoc();
            $stmtDif->close();

            $dificultadNombre = $resDif['Nombre'] ?? 'Normal';
            $totalCartas = $parejasPedidas > 0 ? $parejasPedidas * 2 : (int) ($resDif['Cuadricula'] ?? 12);
            $numParejas  = max(1, (int) floor($totalCartas / 2));
            $tiempo      = $tiempoPedido > 0 ? $tiempoPedido : (int) ($resDif['Tiempo'] ?? 120);

            // Consultar cartas normales y sus opuestas de la categoría seleccionada
            $sql = "SELECT 
                        c.idCarta,
                        c.Nombre AS nombreNormal,
                        c.Mensaje AS mensajeNormal,
                        c.Foto AS fotoNormal,
                        o.Nombre AS nombreOpuesta,
                        o.Mensaje AS mensajeOpuesta,
                        o.Foto AS fotoOpuesta
                    FROM cartas c
                    INNER JOIN cartas_opuestas o ON o.idCarta = c.idCarta
                    WHERE c.idCategoria = ?
                    ORDER BY RAND()
                    LIMIT ?";

            $stmt = $this->db->conexion->prepare($sql);
            $stmt->bind_param("ii", $idCategoria, $numParejas);
            $stmt->execute();
            $resultado = $stmt->get_result();

            $mazo = [];
            while ($fila = $resultado->fetch_assoc()) {
                $mazo[] = [
                    'idCarta' => (int) $fila['idCarta'],
                    'tipo'    => 'normal',
                    'nombre'  => $fila['nombreNormal'],
                    'mensaje' => $fila['mensajeNormal'],
                    'foto'    => $fila['fotoNormal'],
                ];
                $mazo[] = [
                    'idCarta' => (int) $fila['idCarta'],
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
            $puntos         = isset($_POST['puntos']) ? (int) $_POST['puntos'] : 0;
            $tiempoRestante = isset($_POST['tiempoRestante']) ? max(0, (int) $_POST['tiempoRestante']) : 0;
            $fallos         = isset($_POST['fallos']) ? max(0, (int) $_POST['fallos']) : 0;
            $idUsuario = $_SESSION['idUsuario'] ?? $_SESSION['idJugador'] ?? $_SESSION['id'] ?? null;
            $nickname  = $_SESSION['nickname'] ?? null;

            if ($puntos <= 0 || (!$idUsuario && !$nickname)) {
                echo json_encode([
                    'ok'      => false,
                    'mensaje' => 'Sin puntos o usuario no identificado'
                ]);
                exit;
            }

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
                $sql = "UPDATE jugador SET puntuacionTotal = COALESCE(puntuacionTotal, 0) + ? WHERE idJugador = ?";
                $stmt = $this->db->conexion->prepare($sql);
                $stmt->bind_param("ii", $puntos, $idUsuario);
            } else {
                $sql = "UPDATE jugador j
                        INNER JOIN usuario u ON j.idJugador = u.idUsuario
                        SET j.puntuacionTotal = COALESCE(j.puntuacionTotal, 0) + ?
                        WHERE u.Nickname = ?";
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
}