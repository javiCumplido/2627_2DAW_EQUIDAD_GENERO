<?php

require_once __DIR__ . "/../config/configdb.php";

class M_Usuario extends Conexion
{
    //muestra un mensaje legible segun el codigo de error de mysql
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

    //da de alta un usuario con contraseña cifrada y lo registra como jugador usando una transaccion
    public function registrar($nickname, $password)
    {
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
            $this->errores($e);
            return false;
        }
    }

    //busca y devuelve los datos de un usuario a partir de su nickname
    public function buscarUsuario($nickname)
    {
        try {
            $stmt = $this->conexion->prepare("SELECT * FROM usuario WHERE Nickname = ?");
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

    //comprueba si un usuario existe en la tabla admin
    public function comprobarAdmin($idUsuario)
    {
        try {
            $stmt = $this->conexion->prepare("SELECT COUNT(*) > 0 AS existe_admin FROM admin WHERE idAdmin = ?");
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

    //obtiene todos los usuarios registrados ordenados por id
    public function listarUsuarios()
    {
        try {
            $consulta = "SELECT usuario.*, (admin.idAdmin IS NOT NULL) AS esAdmin FROM usuario LEFT JOIN admin on usuario.idUsuario = admin.idAdmin";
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

    //elimina un usuario de la base de datos usando su id
    public function borrarUsuario($idUsuario)
    {
        try {
            $consulta = "DELETE FROM usuario WHERE idUsuario = ?";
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

    //obtiene los datos de la tabla jugador asociados a un id de usuario
    public function obtenerJugador($idUsuario)
    {
        try {
            $consulta = "SELECT * FROM jugador WHERE idJugador = ?";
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

    //crea un usuario con rol de administrador y lo inserta en la tabla admin usando una transaccion
    public function crearAdmin($nickname, $password)
    {
        try {
            $this->conexion->begin_transaction();

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $stmtUsuario = $this->conexion->prepare("INSERT INTO usuario (Nickname, Password) VALUES (?, ?)");
            $stmtUsuario->bind_param("ss", $nickname, $passwordHash);
            $stmtUsuario->execute();
            $idUsuario = $this->conexion->insert_id;
            $stmtUsuario->close();

            $stmtAdmin = $this->conexion->prepare("INSERT INTO admin (idAdmin, superAdmin) VALUES (?, 0)");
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

    //actualiza el nickname de un usuario existente
    public function cambiarNombre($idUsuario, $nickname)
    {
        try {
            $consulta = "UPDATE usuario SET Nickname = ? WHERE idUsuario = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("si", $nickname, $idUsuario);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->conexion->rollback();
            $this->errores($e);
            return false;
        }
    }

    //cifra y actualiza la contraseña de un usuario
    public function cambiarContrasena($idUsuario, $password)
    {
        try {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $consulta = "UPDATE usuario SET Password = ? WHERE idUsuario = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("si", $passwordHash, $idUsuario);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->conexion->rollback();
            $this->errores($e);
            return false;
        }
    }
    
    //guarda la ruta de la foto de perfil del usuario en la base de datos
    public function guardarRutaFoto($idUsuario, $foto)
    {
        //ALTER TABLE usuario ADD COLUMN foto VARCHAR(255) NULL DEFAULT NULL
        
        try {
            $consulta = "UPDATE usuario SET foto = ? WHERE idUsuario = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("si", $foto, $idUsuario);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } 
        catch (mysqli_sql_exception $e) {
            $this->conexion->rollback();
            $this->errores($e);
            return false;
        }
    }
}