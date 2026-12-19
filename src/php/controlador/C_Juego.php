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