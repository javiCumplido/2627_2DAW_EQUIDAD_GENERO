<?php

require_once __DIR__ . "/../config/configdb.php";

class M_Usuario extends Conexion
{
    public string $error = "";

    // guarda el mensaje de un error de la base de datos para que lo muestre el controlador
    private function manejarError(mysqli_sql_exception $e)
    {
        switch ($e->getCode()) {
            case 1062:
                $this->error = "Ese nickname ya está en uso";
                break;
            case 1048:
                $this->error = "No puedes dejar un campo vacio";
                break;
            case 1364:
                $this->error = "Falta introducir un campo obligatorio";
                break;
            case 1406:
                $this->error = "El texto introducido es demasiado largo (máximo 15 caracteres para el nickname)";
                break;
            case 1049:
                $this->error = "La base de datos no existe";
                break;
            case 1146:
                $this->error = "La tabla no existe";
                break;
            case 1054:
                $this->error = "La columna no existe";
                break;
            case 1064:
                $this->error = "Error en la sintaxis SQL";
                break;
            case 2002:
                $this->error = "No se ha podido conectar con el servidor";
                break;
            case 2006:
                $this->error = "Se ha perdido la conexion con MySQL";
                break;
            case 1452:
                $this->error = "La clave foranea no existe";
                break;
            case 1366:
                $this->error = "El valor introducido no es correcto";
                break;
            default:
                $this->error = "Error: " . $e->getMessage();
                break;
        }
    }

    public function registrar($nickname, $password)
    {
        $this->error = "";
        try {
            $this->conexion->begin_transaction();

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $stmtUsuario = $this->conexion->prepare("INSERT INTO usuario (Nickname, Password) VALUES (?, ?)");
            $stmtUsuario->bind_param("ss", $nickname, $passwordHash);
            $stmtUsuario->execute();
            $idUsuario = $this->conexion->insert_id;
            $stmtUsuario->close();

            $stmtJugador = $this->conexion->prepare("INSERT INTO jugador (idJugador, puntuacionTotal) VALUES (?, 0)");
            $stmtJugador->bind_param("i", $idUsuario);
            $stmtJugador->execute();
            $stmtJugador->close();

            $this->conexion->commit();
            return $idUsuario;
        } catch (mysqli_sql_exception $e) {
            $this->conexion->rollback();
            $this->manejarError($e);
            return false;
        }
    }

    public function buscarUsuario($nickname)
    {
        $this->error = "";
        try {
            $stmt = $this->conexion->prepare(
                "SELECT idUsuario AS id, Nickname AS nickname, Password AS password, foto
                 FROM usuario WHERE Nickname = ?"
            );
            $stmt->bind_param("s", $nickname);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $usuario = $resultado->fetch_assoc();
            $stmt->close();

            return $usuario ?: false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function comprobarAdmin($idUsuario)
    {
        $this->error = "";
        try {
            $stmt = $this->conexion->prepare("SELECT COUNT(*) > 0 AS existe_admin FROM admin WHERE idAdmin = ?");
            $stmt->bind_param("i", $idUsuario);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $fila = $resultado->fetch_assoc();
            $stmt->close();

            return (bool) $fila["existe_admin"];
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function obtenerRol($idUsuario)
    {
        $this->error = "";
        try {
            $stmtAdmin = $this->conexion->prepare("SELECT SuperAdmin FROM admin WHERE idAdmin = ? LIMIT 1");
            $stmtAdmin->bind_param("i", $idUsuario);
            $stmtAdmin->execute();
            $admin = $stmtAdmin->get_result()->fetch_assoc();
            $stmtAdmin->close();

            if ($admin) {
                return (int) $admin['SuperAdmin'] === 1 ? 'superadmin' : 'admin';
            }

            $stmtJug = $this->conexion->prepare("SELECT idJugador FROM jugador WHERE idJugador = ? LIMIT 1");
            $stmtJug->bind_param("i", $idUsuario);
            $stmtJug->execute();
            $jug = $stmtJug->get_result()->fetch_assoc();
            $stmtJug->close();

            return $jug ? 'jugador' : null;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return null;
        }
    }

    public function listarAdmins()
    {
        $this->error = "";
        try {
            $consulta = "SELECT u.idUsuario AS id, u.Nickname AS nickname
                         FROM usuario u
                         INNER JOIN admin a ON u.idUsuario = a.idAdmin
                         WHERE a.SuperAdmin = 0
                         ORDER BY u.idUsuario ASC";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->execute();
            $resultado = $stmt->get_result();

            $datos = [];
            while ($fila = $resultado->fetch_assoc()) {
                $datos[] = $fila;
            }
            $stmt->close();

            return $datos;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarJugadores()
    {
        $this->error = "";
        try {
            $consulta = "SELECT u.idUsuario AS id, u.Nickname AS nickname
                         FROM usuario u
                         INNER JOIN jugador j ON u.idUsuario = j.idJugador
                         ORDER BY u.idUsuario ASC";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->execute();
            $resultado = $stmt->get_result();

            $datos = [];
            while ($fila = $resultado->fetch_assoc()) {
                $datos[] = $fila;
            }
            $stmt->close();

            return $datos;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarUsuarios()
    {
        $this->error = "";
        try {
            $consulta = "SELECT u.idUsuario AS id, u.Nickname AS nickname, (a.idAdmin IS NOT NULL) AS esAdmin
                         FROM usuario u
                         LEFT JOIN admin a ON u.idUsuario = a.idAdmin";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->execute();
            $resultado = $stmt->get_result();

            $datos = [];
            while ($fila = $resultado->fetch_assoc()) {
                $datos[] = $fila;
            }
            $stmt->close();

            return $datos;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function borrarUsuario($idUsuario)
    {
        $this->error = "";
        try {
            $consulta = "DELETE FROM usuario WHERE idUsuario = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idUsuario);
            $resultado = $stmt->execute();
            $stmt->close();

            return (bool) $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function obtenerJugador($idUsuario)
    {
        $this->error = "";
        try {
            $consulta = "SELECT idJugador AS id_jugador, puntuacionTotal AS puntuacion_total
                         FROM jugador WHERE idJugador = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idUsuario);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $fila = $resultado ? $resultado->fetch_assoc() : null;
            $stmt->close();

            return $fila ?: false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function crearAdmin($nickname, $password)
    {
        $this->error = "";
        try {
            $this->conexion->begin_transaction();

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $stmtUsuario = $this->conexion->prepare("INSERT INTO usuario (Nickname, Password) VALUES (?, ?)");
            $stmtUsuario->bind_param("ss", $nickname, $passwordHash);
            $stmtUsuario->execute();
            $idUsuario = $this->conexion->insert_id;
            $stmtUsuario->close();

            $stmtAdmin = $this->conexion->prepare("INSERT INTO admin (idAdmin, SuperAdmin) VALUES (?, 0)");
            $stmtAdmin->bind_param("i", $idUsuario);
            $stmtAdmin->execute();
            $stmtAdmin->close();

            $this->conexion->commit();
            return $idUsuario;
        } catch (mysqli_sql_exception $e) {
            $this->conexion->rollback();
            $this->manejarError($e);
            return false;
        }
    }

    public function cambiarNombre($idUsuario, $nickname)
    {
        $this->error = "";
        try {
            $consulta = "UPDATE usuario SET Nickname = ? WHERE idUsuario = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("si", $nickname, $idUsuario);
            $resultado = $stmt->execute();
            $stmt->close();

            return (bool) $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function cambiarContrasena($idUsuario, $password)
    {
        $this->error = "";
        try {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $consulta = "UPDATE usuario SET Password = ? WHERE idUsuario = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("si", $passwordHash, $idUsuario);
            $resultado = $stmt->execute();
            $stmt->close();

            return (bool) $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function guardarRutaFoto($idUsuario, $foto)
    {
        $this->error = "";
        try {
            $consulta = "UPDATE usuario SET foto = ? WHERE idUsuario = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("si", $foto, $idUsuario);
            $resultado = $stmt->execute();
            $stmt->close();

            return (bool) $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function obtenerRanking()
    {
        $this->error = "";
        try {
            $consulta = "SELECT j.idJugador AS id_jugador, u.Nickname AS nickname, u.foto, j.puntuacionTotal AS puntuacion_total
                         FROM usuario u
                         INNER JOIN jugador j ON j.idJugador = u.idUsuario
                         ORDER BY j.puntuacionTotal DESC";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->execute();
            $resultado = $stmt->get_result();

            $datos = [];
            while ($fila = $resultado->fetch_assoc()) {
                $datos[] = $fila;
            }
            $stmt->close();

            return $datos;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    // datos de un usuario por su id
    public function buscarUsuarioPorId($idUsuario)
    {
        $this->error = "";
        try {
            $stmt = $this->conexion->prepare("SELECT idUsuario AS id, Nickname AS nickname, Password AS password, foto FROM usuario WHERE idUsuario = ? LIMIT 1");
            $stmt->bind_param("i", $idUsuario);
            $stmt->execute();
            $usuario = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            return $usuario ?: false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    // suma puntos al total acumulado de un jugador
    public function sumarPuntos($idJugador, $puntos)
    {
        $this->error = "";
        try {
            $stmt = $this->conexion->prepare("UPDATE jugador SET puntuacionTotal = COALESCE(puntuacionTotal, 0) + ? WHERE idJugador = ?");
            $stmt->bind_param("ii", $puntos, $idJugador);
            $stmt->execute();
            $cambiadas = $stmt->affected_rows;
            $stmt->close();

            // sumar 0 puntos no cambia ninguna fila: cuenta como guardado si el jugador existe
            if ($cambiadas === 0) {
                $stmtExiste = $this->conexion->prepare("SELECT 1 FROM jugador WHERE idJugador = ?");
                $stmtExiste->bind_param("i", $idJugador);
                $stmtExiste->execute();
                $existe = (bool) $stmtExiste->get_result()->fetch_assoc();
                $stmtExiste->close();
                return $existe;
            }

            return true;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }
}