<?php

require_once __DIR__ . "/../config/configdb.php";

class M_Usuario extends Conexion
{
    private function errores(mysqli_sql_exception $e)
    {
        switch ($e->getCode()) {
            case 1062:
                echo "Ese nickname ya está en uso";
                break;
            case 1048:
                echo "No puedes dejar un campo vacio";
                break;
            case 1364:
                echo "Falta introducir un campo obligatorio";
                break;
            case 1406:
                echo "El texto introducido es demasiado largo (máximo 15 caracteres para el nickname)";
                break;
            case 1049:
                echo "La base de datos no existe";
                break;
            case 1146:
                echo "La tabla no existe";
                break;
            case 1054:
                echo "La columna no existe";
                break;
            case 1064:
                echo "Error en la sintaxis SQL";
                break;
            case 2002:
                echo "No se ha podido conectar con el servidor";
                break;
            case 2006:
                echo "Se ha perdido la conexion con MySQL";
                break;
            default:
                echo "Error: " . $e->getMessage();
                break;
        }
    }

    public function registrar($nickname, $password)
    {
        try {
            $this->conexion->begin_transaction();

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $stmtUsuario = $this->conexion->prepare("INSERT INTO Usuario (Nickname, Password) VALUES (?, ?)");
            $stmtUsuario->bind_param("ss", $nickname, $passwordHash);
            $stmtUsuario->execute();
            $idUsuario = $this->conexion->insert_id;
            $stmtUsuario->close();

            $stmtJugador = $this->conexion->prepare("INSERT INTO Jugador (idJugador, puntuacionTotal) VALUES (?, 0)");
            $stmtJugador->bind_param("i", $idUsuario);
            $stmtJugador->execute();
            $stmtJugador->close();

            $this->conexion->commit();
            return $idUsuario;
        } catch (mysqli_sql_exception $e) {
            $this->conexion->rollback();
            $this->errores($e);
            return false;
        }
    }

    public function buscarUsuario($nickname)
    {
        try {
            $stmt = $this->conexion->prepare("SELECT * FROM Usuario WHERE Nickname = ?");
            $stmt->bind_param("s", $nickname);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $usuario = $resultado->fetch_assoc();
            $stmt->close();

            return $usuario ?: false;
        } catch (mysqli_sql_exception $e) {
            $this->errores($e);
            return false;
        }
    }

    public function comprobarAdmin($idUsuario)
    {
        try {
            $stmt = $this->conexion->prepare("SELECT COUNT(*) > 0 AS existe_admin FROM Admin WHERE idAdmin = ?");
            $stmt->bind_param("i", $idUsuario);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $fila = $resultado->fetch_assoc();
            $stmt->close();

            return (bool)$fila["existe_admin"];
        } catch (mysqli_sql_exception $e) {
            $this->errores($e);
            return false;
        }
    }

    public function listarUsuarios()
    {
        try {
            $consulta = "SELECT Usuario.*, (Admin.idAdmin IS NOT NULL) AS esAdmin
                         FROM Usuario
                         LEFT JOIN Admin ON Usuario.idUsuario = Admin.idAdmin";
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
            $this->errores($e);
            return false;
        }
    }

    public function borrarUsuario($idUsuario)
    {
        try {
            $consulta = "DELETE FROM Usuario WHERE idUsuario = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idUsuario);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->errores($e);
            return false;
        }
    }

    public function obtenerJugador($idUsuario)
    {
        try {
            $consulta = "SELECT * FROM Jugador WHERE idJugador = ?";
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
            $this->errores($e);
            return false;
        }
    }

    public function crearAdmin($nickname, $password)
    {
        try {
            $this->conexion->begin_transaction();

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $stmtUsuario = $this->conexion->prepare("INSERT INTO Usuario (Nickname, Password) VALUES (?, ?)");
            $stmtUsuario->bind_param("ss", $nickname, $passwordHash);
            $stmtUsuario->execute();
            $idUsuario = $this->conexion->insert_id;
            $stmtUsuario->close();

            $stmtAdmin = $this->conexion->prepare("INSERT INTO Admin (idAdmin, SuperAdmin) VALUES (?, 0)");
            $stmtAdmin->bind_param("i", $idUsuario);
            $stmtAdmin->execute();
            $stmtAdmin->close();

            $this->conexion->commit();
            return $idUsuario;
        } catch (mysqli_sql_exception $e) {
            $this->conexion->rollback();
            $this->errores($e);
            return false;
        }
    }

    public function cambiarNombre($idUsuario, $nickname)
    {
        try {
            $consulta = "UPDATE Usuario SET Nickname = ? WHERE idUsuario = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("si", $nickname, $idUsuario);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->errores($e);
            return false;
        }
    }

    public function cambiarContrasena($idUsuario, $password)
    {
        try {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $consulta = "UPDATE Usuario SET Password = ? WHERE idUsuario = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("si", $passwordHash, $idUsuario);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->errores($e);
            return false;
        }
    }

    public function guardarRutaFoto($idUsuario, $foto)
    {
        try {
            $consulta = "UPDATE Usuario SET foto = ? WHERE idUsuario = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("si", $foto, $idUsuario);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->errores($e);
            return false;
        }
    }

    public function obtenerRanking(){
        try{
            $consulta = "SELECT jugador.idJugador, usuario.Nickname, usuario.foto, jugador.puntuacionTotal FROM usuario INNER JOIN jugador ON jugador.idJugador = usuario.idUsuario ORDER BY jugador.puntuacionTotal DESC";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->execute();
            $resultado = $stmt->get_result();

            $datos = [];
            while ($fila = $resultado->fetch_assoc()) {
                $datos[] = $fila;
            }

            $stmt->close();
            return $datos;
        }catch(mysqli_sql_exception $e){
            $this->errores($e);
            return false;
        }
    }
}
