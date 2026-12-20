<?php

require_once __DIR__ . "/../config/configdb.php";

class M_Cartas extends Conexion
{
    public $error = "";

    private function manejarError(mysqli_sql_exception $e)
    {
        switch ($e->getCode()) {
            case 1062:
                $this->error = "Dato repetido en la base de datos";
                break;
            case 1451:
                $this->error = "No se puede borrar porque tiene registros relacionados";
                break;
            case 1452:
                $this->error = "La clave foranea no existe";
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
            case 1366:
                $this->error = "El valor introducido no es correcto";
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
            default:
                $this->error = "Error: " . $e->getMessage();
                break;
        }
    }

    public function guardarCategoria($categoria)
    {
        $this->error = "";
        try {
            $consulta = "INSERT INTO categoria (Nombre) VALUES (?)";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("s", $categoria);
            $resultado = $stmt->execute();
            $stmt->close();

            return (bool)$resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
        }

        return false;
    }

    public function listarCategorias()
    {
        $this->error = "";
        try {
            $consulta = "SELECT categoria.*, categoria.idCategoria AS id_categoria, categoria.Nombre AS nombre FROM categoria ORDER BY idCategoria ASC";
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
        }

        return false;
    }

    public function obtenerCategoria($idCategoria)
    {
        $this->error = "";
        try {
            $consulta = "SELECT categoria.*, categoria.idCategoria AS id_categoria, categoria.Nombre AS nombre FROM categoria WHERE idCategoria = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idCategoria);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $stmt->close();

            if ($resultado && $resultado->num_rows > 0) {
                return $resultado->fetch_assoc();
            }
            return false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
        }

        return false;
    }

    public function modificarCategoria($idCategoria, $categoria)
    {
        $this->error = "";
        try {
            $consulta = "UPDATE categoria SET Nombre = ? WHERE idCategoria = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("si", $categoria, $idCategoria);
            $resultado = $stmt->execute();
            $stmt->close();

            return (bool)$resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
        }

        return false;
    }

    public function borrarCategoria($idCategoria)
    {
        $this->error = "";
        try {
            $consulta = "DELETE FROM categoria WHERE idCategoria = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idCategoria);
            $stmt->execute();
            $borradas = $stmt->affected_rows;
            $stmt->close();

            return $borradas > 0;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
        }

        return false;
    }

    public function guardarCartas($idCategoria, $nombreCarta, $mensajeCarta, $fotoCarta)
    {
        $this->error = "";
        try {
            $consulta = "INSERT INTO cartas (idCategoria, Nombre, Mensaje, Foto) VALUES (?, ?, ?, ?)";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("isss", $idCategoria, $nombreCarta, $mensajeCarta, $fotoCarta);
            $resultado = $stmt->execute();
            $stmt->close();

            return (bool)$resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
        }

        return false;
    }

    public function listarCartas()
    {
        $this->error = "";
        try {
            $consulta = "SELECT cartas.*, cartas.Foto AS foto, cartas.idCarta AS id_carta, cartas.Nombre AS nombre, cartas.Mensaje AS mensaje FROM cartas";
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
        }

        return false;
    }

    public function guardarCartasOpuestas($idCarta, $nombreCarta, $mensajeCarta, $fotoCarta)
    {
        $this->error = "";
        try {
            $consulta = "INSERT INTO cartas_opuestas (idCarta, Nombre, Mensaje, Foto) VALUES (?, ?, ?, ?)";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("isss", $idCarta, $nombreCarta, $mensajeCarta, $fotoCarta);
            $resultado = $stmt->execute();
            $stmt->close();

            return (bool)$resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
        }

        return false;
    }

    public function listarCartasCategoria($idCategoria)
    {
        $this->error = "";
        try {
            $consulta = "SELECT cartas.*, cartas.Foto AS foto, cartas.idCarta AS id_carta, cartas.Nombre AS nombre, cartas.Mensaje AS mensaje FROM cartas WHERE idCategoria = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idCategoria);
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
        }

        return false;
    }

    public function obtenerCarta($idCarta)
    {
        $this->error = "";
        try {
            $consulta = "SELECT cartas.*, cartas.Foto AS foto, cartas.idCarta AS id_carta, cartas.Nombre AS nombre, cartas.Mensaje AS mensaje FROM cartas WHERE idCarta = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idCarta);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $stmt->close();

            if ($resultado && $resultado->num_rows > 0) {
                return $resultado->fetch_assoc();
            }
            return false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
        }

        return false;
    }

    public function modificarCarta($idCarta, $nombreCarta, $mensajeCarta, $fotoCarta)
    {
        $this->error = "";
        try {
            $consulta = "UPDATE cartas SET Nombre = ?, Mensaje = ?, Foto = ? WHERE idCarta = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("sssi", $nombreCarta, $mensajeCarta, $fotoCarta, $idCarta);
            $resultado = $stmt->execute();
            $stmt->close();

            return (bool)$resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
        }

        return false;
    }

    public function borrarCarta($idCarta)
    {
        $this->error = "";
        try {
            $consulta = "DELETE FROM cartas WHERE idCarta = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idCarta);
            $stmt->execute();
            $borradas = $stmt->affected_rows;
            $stmt->close();

            return $borradas > 0;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
        }

        return false;
    }

    public function listarCartasOpuestas($idCarta)
    {
        $this->error = "";
        try {
            $consulta = "SELECT cartas_opuestas.*, cartas_opuestas.Foto AS foto, cartas_opuestas.idCartaOpuesta AS id_carta_opuesta, cartas_opuestas.Nombre AS nombre, cartas_opuestas.Mensaje AS mensaje FROM cartas_opuestas WHERE idCarta = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idCarta);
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
        }

        return false;
    }

    public function obtenerCartaOpuesta($idCartaOpuesta)
    {
        $this->error = "";
        try {
            $consulta = "SELECT cartas_opuestas.*, cartas_opuestas.Foto AS foto, cartas_opuestas.idCartaOpuesta AS id_carta_opuesta, cartas_opuestas.Nombre AS nombre, cartas_opuestas.Mensaje AS mensaje FROM cartas_opuestas WHERE idCartaOpuesta = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idCartaOpuesta);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $stmt->close();

            if ($resultado && $resultado->num_rows > 0) {
                return $resultado->fetch_assoc();
            }
            return false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
        }

        return false;
    }

    public function modificarCartaOpuesta($idCartaOpuesta, $nombreCarta, $mensajeCarta, $fotoCarta)
    {
        $this->error = "";
        try {
            $consulta = "UPDATE cartas_opuestas SET Nombre = ?, Mensaje = ?, Foto = ? WHERE idCartaOpuesta = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("sssi", $nombreCarta, $mensajeCarta, $fotoCarta, $idCartaOpuesta);
            $resultado = $stmt->execute();
            $stmt->close();

            return (bool)$resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
        }

        return false;
    }

    public function borrarCartaOpuesta($idCartaOpuesta)
    {
        $this->error = "";
        try {
            $consulta = "DELETE FROM cartas_opuestas WHERE idCartaOpuesta = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idCartaOpuesta);
            $stmt->execute();
            $borradas = $stmt->affected_rows;
            $stmt->close();

            return $borradas > 0;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
        }

        return false;
    }

    public function listarDificultades()
    {
        $this->error = "";
        try {
            $consulta = "SELECT idDificultad AS id_dificultad, Nombre AS nombre, Cuadricula AS cuadricula, Tiempo AS tiempo FROM dificultad ORDER BY idDificultad ASC";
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
        }

        return [];
    }

    public function cartasCategoria($idCategoria)
    {
        $this->error = "";
        try {
            $consulta = "SELECT
                            c.idCarta AS id,
                            c.Nombre AS nombre,
                            c.Mensaje AS mensaje,
                            c.Foto AS foto,
                            co.Nombre AS nombreCartaOpuesta,
                            co.Mensaje AS mensajeCartaOpuesta,
                            co.Foto AS fotoCartaOpuesta
                         FROM cartas c
                         INNER JOIN cartas_opuestas co ON co.idCarta = c.idCarta
                         WHERE c.idCategoria = ?
                         ORDER BY RAND()";

            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idCategoria);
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
        }

        return [];
    }
}