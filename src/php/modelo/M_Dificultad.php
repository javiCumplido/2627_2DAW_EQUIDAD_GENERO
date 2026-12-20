<?php

require_once __DIR__ . "/../config/configdb.php";

class M_Dificultad extends Conexion
{
    public $error = "";

    // guarda el mensaje de un error de la base de datos para que lo muestre el controlador
    private function manejarError(mysqli_sql_exception $e)
    {
        switch ($e->getCode()) {
            case 1062:
                $this->error = "Dato repetido en la base de datos";
                break;
            case 1048:
                $this->error = "No puedes dejar un campo vacio";
                break;
            case 1364:
                $this->error = "Falta introducir un campo obligatorio";
                break;
            case 1406:
                $this->error = "El texto introducido es demasiado largo";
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

    // Devuelve todas las dificultades.
    public function obtenerDificultades()
    {
        $this->error = "";
        try {
            $consulta = "SELECT Dificultad.*, Dificultad.id AS id_dificultad FROM Dificultad";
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

    // Devuelve una dificultad por su id.
    public function obtenerDificultad($idDificultad)
    {
        $this->error = "";
        try {
            $consulta = "SELECT Dificultad.*, Dificultad.id AS id_dificultad FROM Dificultad WHERE id = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idDificultad);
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

    // Cambia la cuadricula y el tiempo de una dificultad.
    public function modificarDificultad($idDificultad, $cuadricula, $tiempo)
    {
        $this->error = "";
        try {
            $consulta = "UPDATE Dificultad SET cuadricula = ?, tiempo = ? WHERE id = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("iii", $cuadricula, $tiempo, $idDificultad);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }
}
