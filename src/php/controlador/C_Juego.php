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

    function inicio()
    {
        $this->vista = __DIR__ . "/../vista/v-mostrar-juego.php";
        $idSala = isset($_GET['idSala']) ? (int) $_GET['idSala'] : 0;
        $sala = $idSala > 0 ? $this->modeloSala->obtenerSalaPorId($idSala) : false;

        if ($idSala <= 0) {
            unset($_SESSION['idPartidaHistorial']);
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

        try {
            $idSala       = isset($_GET['idSala']) ? (int) $_GET['idSala'] : 0;
            $idCategoria  = isset($_GET['idCategoria']) ? (int) $_GET['idCategoria'] : 1;
            $idDificultad = isset($_GET['idDificultad']) ? (int) $_GET['idDificultad'] : 2;
            $parejasPedidas = isset($_GET['parejas']) ? (int) $_GET['parejas'] : 0;
            $tiempoPedido   = isset($_GET['tiempo']) ? (int) $_GET['tiempo'] : 0;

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

            // Consultar dificultad en BD
            $sqlDif = "SELECT Nombre AS nombre, Cuadricula AS cuadricula, Tiempo AS tiempo FROM dificultad WHERE idDificultad = ?";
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
                        c.idCarta AS id_carta,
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
            $idUsuario = $_SESSION['idUsuario'] ?? $_SESSION['idJugador'] ?? $_SESSION['id'] ?? null;
            $nickname  = $_SESSION['nickname'] ?? null;

            if (!$idUsuario && !$nickname) {
                echo json_encode([
                    'ok'      => false,
                    'mensaje' => 'Usuario no identificado'
                ]);
                exit;
            }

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