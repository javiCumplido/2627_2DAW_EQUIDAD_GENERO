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

        //carga la vista principal del tablero de juego
        function inicio()
        {
            $this->vista = __DIR__ . "/../vista/v_mostrarJuego.php";
        }

        //recibe los puntos por post y se los suma al usuario actual en la base de datos
        function guardarPuntuacion()
        {
            header('Content-Type: application/json; charset=utf-8');

            //inicia la sesion si no estaba abierta ya
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            try {
                $puntos = isset($_POST['puntos']) ? (int) $_POST['puntos'] : 0;
                $idUsuario = $_SESSION['idUsuario'] ?? $_SESSION['id'] ?? null;

                //si no llegan puntos o no hay sesion iniciada devuelve aviso en json
                if ($puntos <= 0 || !$idUsuario) {
                    echo json_encode(['ok' => false, 'mensaje' => 'Sin puntos o usuario no identificado']);
                    exit;
                }

                //actualiza la puntuacion total sumando la nueva
                $sql = "UPDATE usuarios SET puntuacionTotal = COALESCE(puntuacionTotal, 0) + ? WHERE idUsuario = ?";
                $stmt = $this->db->conexion->prepare($sql);
                $stmt->bind_param("ii", $puntos, $idUsuario);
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
?>