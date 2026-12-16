<?php

require_once __DIR__ . "/../config/configdb.php";

class C_Juego
{
    public string $vista;

    function inicio()
    {
        $this->vista = __DIR__ . "/../vista/v_mostrarJuego.php";
    }

    function guardarPuntuacion()
    {
        header('Content-Type: application/json; charset=utf-8');

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        try {
            $puntos = isset($_POST['puntos']) ? (int) $_POST['puntos'] : 0;
            $idUsuario = $_SESSION['idUsuario'] ?? $_SESSION['id'] ?? null;

            if ($puntos <= 0 || !$idUsuario) {
                echo json_encode(['ok' => false, 'mensaje' => 'Sin puntos o usuario no identificado']);
                exit;
            }

            $db = new Conexion();
            $sql = "UPDATE usuarios SET puntuacionTotal = COALESCE(puntuacionTotal, 0) + ? WHERE idUsuario = ?";
            $stmt = $db->conexion->prepare($sql);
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