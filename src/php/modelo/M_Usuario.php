<?php

require_once __DIR__ . "/../config/configdb.php";

class M_Usuario extends Conexion
{
    public $error = "";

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

    // Crea un usuario y su ficha de jugador con el nickname y la contrasena.
    public function registrar($nickname, $password)
    {
        $this->error = "";
        try {
            $this->conexion->begin_transaction();

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $stmtUsuario = $this->conexion->prepare("INSERT INTO Usuario (nickname, password) VALUES (?, ?)");
            $stmtUsuario->bind_param("ss", $nickname, $passwordHash);
            $stmtUsuario->execute();
            $idUsuario = $this->conexion->insert_id;
            $stmtUsuario->close();

            $stmtJugador = $this->conexion->prepare("INSERT INTO Jugador (id, puntuacion_total) VALUES (?, 0)");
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

    // Devuelve un usuario por su nickname.
    public function buscarUsuario($nickname)
    {
        $this->error = "";
        try {
            $stmt = $this->conexion->prepare("SELECT * FROM Usuario WHERE nickname = ?");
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

    // Comprueba si un usuario es administrador.
    public function comprobarAdmin($idUsuario)
    {
        $this->error = "";
        try {
            $stmt = $this->conexion->prepare("SELECT COUNT(*) > 0 AS existe_admin FROM Admin WHERE id = ?");
            $stmt->bind_param("i", $idUsuario);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $fila = $resultado->fetch_assoc();
            $stmt->close();

            return (bool)$fila["existe_admin"];
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }
    // devuelve el rol de un usuario: 'superadmin', 'admin', 'jugador' o null si no existe.
    public function obtenerRol($idUsuario)
    {
        $this->error = "";
        try {
            $consulta = "SELECT (a.id IS NOT NULL) AS esAdmin, COALESCE(a.es_super_admin + 0, 0) AS esSuperAdmin
                         FROM Usuario u
                         LEFT JOIN Admin a ON a.id = u.id
                         WHERE u.id = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idUsuario);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $fila = $resultado->fetch_assoc();
            $stmt->close();

            if (!$fila) {
                return null;
            }
            if ($fila['esSuperAdmin']) {
                return 'superadmin';
            }
            if ($fila['esAdmin']) {
                return 'admin';
            }
            return 'jugador';
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return null;
        }
    }
    // lista de jugadores (usuarios sin fila en admin), para el panel de admins normales.
    public function listarJugadores()
    {
        $this->error = "";
        try {
            $consulta = "SELECT u.* FROM Usuario u
                         LEFT JOIN Admin a ON a.id = u.id
                         WHERE a.id IS NULL
                         ORDER BY u.id ASC";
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
    // lista de admins normales (excluye al superadmin), para el panel del superadmin.
    public function listarAdmins()
    {
        $this->error = "";
        try {
            $consulta = "SELECT u.* FROM Usuario u
                         INNER JOIN Admin a ON a.id = u.id
                         WHERE a.es_super_admin = 0
                         ORDER BY u.id ASC";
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

    // Borra un usuario y, en cascada, su ficha de jugador o de admin.
    public function borrarUsuario($idUsuario)
    {
        $this->error = "";
        try {
            $consulta = "DELETE FROM Usuario WHERE id = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idUsuario);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    // Devuelve la ficha de jugador de un usuario.
    public function obtenerJugador($idUsuario)
    {
        $this->error = "";
        try {
            $consulta = "SELECT Jugador.*, Jugador.id AS id_jugador FROM Jugador WHERE id = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idUsuario);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $stmt->close();

            if ($resultado && $resultado->num_rows > 0) {
                return $resultado->fetch_assoc();
            }
            return false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    // Crea un usuario y su ficha de administrador normal.
    public function crearAdmin($nickname, $password)
    {
        $this->error = "";
        try {
            $this->conexion->begin_transaction();

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $stmtUsuario = $this->conexion->prepare("INSERT INTO Usuario (nickname, password) VALUES (?, ?)");
            $stmtUsuario->bind_param("ss", $nickname, $passwordHash);
            $stmtUsuario->execute();
            $idUsuario = $this->conexion->insert_id;
            $stmtUsuario->close();

            $stmtAdmin = $this->conexion->prepare("INSERT INTO Admin (id, es_super_admin) VALUES (?, 0)");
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

    // Cambia el nickname de un usuario.
    public function cambiarNombre($idUsuario, $nickname)
    {
        $this->error = "";
        try {
            $consulta = "UPDATE Usuario SET nickname = ? WHERE id = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("si", $nickname, $idUsuario);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    // Cambia la contrasena cifrada de un usuario.
    public function cambiarContrasena($idUsuario, $password)
    {
        $this->error = "";
        try {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $consulta = "UPDATE Usuario SET password = ? WHERE id = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("si", $passwordHash, $idUsuario);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    // Guarda la ruta de la foto de perfil de un usuario.
    public function guardarRutaFoto($idUsuario, $foto)
    {
        $this->error = "";
        try {
            $consulta = "UPDATE Usuario SET foto = ? WHERE id = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("si", $foto, $idUsuario);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    // Devuelve los jugadores ordenados por puntuacion total.
    public function obtenerRanking()
    {
        $this->error = "";
        try {
            $consulta = "SELECT j.id AS id_jugador, u.nickname, u.foto, j.puntuacion_total FROM Usuario u INNER JOIN Jugador j ON j.id = u.id ORDER BY j.puntuacion_total DESC";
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
}
