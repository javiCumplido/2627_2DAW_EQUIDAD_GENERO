<?php

    require_once __DIR__ . "/../config/configdb.php";

    class C_Juego
    {
        public $vista;
        private $db;

        function __construct()
        {
            $this->db = new Conexion();
        }

        // carga la vista principal del tablero de juego
        function inicio()
        {
            $this->vista = __DIR__ . "/../vista/v_mostrarJuego.php";
        }

        // devuelve en JSON las cartas mezcladas (normales + opuestas) para el tablero
        function cargarPartida()
        {
            if (ob_get_length()) {
                ob_clean();
            }
            header('Content-Type: application/json; charset=utf-8');

            try {
                $idCategoria  = isset($_GET['idCategoria']) ? (int) $_GET['idCategoria'] : 1;
                $idDificultad = isset($_GET['idDificultad']) ? (int) $_GET['idDificultad'] : 2;
                $parejasPedidas = isset($_GET['parejas']) ? (int) $_GET['parejas'] : 0;
                $tiempoPedido   = isset($_GET['tiempo']) ? (int) $_GET['tiempo'] : 0;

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
                $puntos    = isset($_POST['puntos']) ? (int) $_POST['puntos'] : 0;
                $idUsuario = $_SESSION['idUsuario'] ?? $_SESSION['idJugador'] ?? $_SESSION['id'] ?? null;
                $nickname  = $_SESSION['nickname'] ?? null;

                if ($puntos <= 0 || (!$idUsuario && !$nickname)) {
                    echo json_encode([
                        'ok'      => false,
                        'mensaje' => 'Sin puntos o usuario no identificado'
                    ]);
                    exit;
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