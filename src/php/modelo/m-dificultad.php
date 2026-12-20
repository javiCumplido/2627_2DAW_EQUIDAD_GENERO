<?php

require_once __DIR__ . "/../config/configdb.php";

class M_Dificultad extends Conexion
{
    private function errores(mysqli_sql_exception $e)
    {
        switch ($e->getCode()) {
            case 1062:
                echo "Dato repetido en la base de datos";
                break;
            case 1048:
                echo "No puedes dejar un campo vacio";
                break;
            case 1364:
                echo "Falta introducir un campo obligatorio";
                break;
            case 1406:
                echo "El texto introducido es demasiado largo";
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

    /**
     * Devuelve todas las dificultades.
     * @return array|false
     */
    public function obtenerDificultades()
    {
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
            $this->errores($e);
            return false;
        }
    }

    /**
     * Devuelve una dificultad por su id.
     * @param int $idDificultad
     * @return array|false
     */
    public function obtenerDificultad($idDificultad)
    {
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
            $this->errores($e);
            return false;
        }
    }

    /**
     * Cambia la cuadricula y el tiempo de una dificultad.
     * @param int $idDificultad
     * @param int $cuadricula
     * @param int $tiempo
     * @return bool
     */
    public function modificarDificultad($idDificultad, $cuadricula, $tiempo)
    {
        try {
            $consulta = "UPDATE Dificultad SET cuadricula = ?, tiempo = ? WHERE id = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("iii", $cuadricula, $tiempo, $idDificultad);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->errores($e);
            return false;
        }
    }
}
