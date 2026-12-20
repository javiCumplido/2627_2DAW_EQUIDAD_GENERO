<?php

require_once __DIR__ . "/../config/configdb.php";

class M_Cartas extends Conexion
{
    private function errores(mysqli_sql_exception $e)
    {
        switch ($e->getCode()) {
            case 1062:
                echo "Dato repetido en la base de datos";
                break;
            case 1451:
                echo "No se puede borrar porque tiene registros relacionados";
                break;
            case 1452:
                echo "La clave foranea no existe";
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
            case 1366:
                echo "El valor introducido no es correcto";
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

    // Crea una categoria nueva.
    // $categoria (string)
    // Devuelve bool
    public function guardarCategoria($categoria)
    {
        try {
            $consulta = "INSERT INTO Categoria (nombre) VALUES (?)";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("s", $categoria);
            $resultado = $stmt->execute();
            $stmt->close();

            return (bool)$resultado;
        } catch (mysqli_sql_exception $e) {
            $this->errores($e);
        }

        return false;
    }

    // Devuelve todas las categorias ordenadas por id.
    // Devuelve array|false
    public function listarCategorias()
    {
        try {
            $consulta = "SELECT Categoria.*, Categoria.id AS id_categoria FROM Categoria ORDER BY id ASC";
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
        }

        return false;
    }

    // Devuelve una categoria por su id.
    // $idCategoria (int)
    // Devuelve array|false
    public function obtenerCategoria($idCategoria)
    {
        try {
            $consulta = "SELECT Categoria.*, Categoria.id AS id_categoria FROM Categoria WHERE id = ?";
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
            $this->errores($e);
        }

        return false;
    }

    // Cambia el nombre de una categoria.
    // $idCategoria (int)
    // $categoria (string)
    // Devuelve bool
    public function modificarCategoria($idCategoria, $categoria)
    {
        try {
            $consulta = "UPDATE Categoria SET nombre = ? WHERE id = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("si", $categoria, $idCategoria);
            $resultado = $stmt->execute();
            $stmt->close();

            return (bool)$resultado;
        } catch (mysqli_sql_exception $e) {
            $this->errores($e);
        }

        return false;
    }

    // Borra una categoria por su id.
    // $idCategoria (int)
    // Devuelve bool
    public function borrarCategoria($idCategoria)
    {
        try {
            $consulta = "DELETE FROM Categoria WHERE id = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idCategoria);
            $stmt->execute();
            $borradas = $stmt->affected_rows;
            $stmt->close();

            return $borradas > 0;
        } catch (mysqli_sql_exception $e) {
            $this->errores($e);
        }

        return false;
    }

    // Crea una carta dentro de una categoria.
    // $idCategoria (int)
    // $nombreCarta (string)
    // $mensajeCarta (string)
    // $fotoCarta (string)
    // Devuelve bool
    public function guardarCartas($idCategoria, $nombreCarta, $mensajeCarta, $fotoCarta)
    {
        try {
            $consulta = "INSERT INTO Carta (id_categoria, nombre, mensaje, foto) VALUES (?, ?, ?, ?)";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("isss", $idCategoria, $nombreCarta, $mensajeCarta, $fotoCarta);
            $resultado = $stmt->execute();
            $stmt->close();

            return (bool)$resultado;
        } catch (mysqli_sql_exception $e) {
            $this->errores($e);
        }

        return false;
    }

    // Devuelve todas las cartas.
    // Devuelve array|false
    public function listarCartas()
    {
        try {
            $consulta = "SELECT Carta.*, Carta.Foto AS foto, Carta.id AS id_carta FROM Carta";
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
        }

        return false;
    }

    // Crea la carta opuesta de una carta.
    // $idCarta (int)
    // $nombreCarta (string)
    // $mensajeCarta (string)
    // $fotoCarta (string)
    // Devuelve bool
    public function guardarCartasOpuestas($idCarta, $nombreCarta, $mensajeCarta, $fotoCarta)
    {
        try {
            $consulta = "INSERT INTO CartaOpuesta (id_carta, nombre, mensaje, foto) VALUES (?, ?, ?, ?)";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("isss", $idCarta, $nombreCarta, $mensajeCarta, $fotoCarta);
            $resultado = $stmt->execute();
            $stmt->close();

            return (bool)$resultado;
        } catch (mysqli_sql_exception $e) {
            $this->errores($e);
        }

        return false;
    }

    // Devuelve las cartas de una categoria con su carta opuesta.
    // $idCategoria (int)
    // Devuelve array|false
    public function listarCartasCategoria($idCategoria)
    {
        try {
            $consulta = "SELECT Carta.*, Carta.Foto AS foto, Carta.id AS id_carta FROM Carta WHERE id_categoria = ?";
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
            $this->errores($e);
        }

        return false;
    }

    // Devuelve una carta por su id.
    // $idCarta (int)
    // Devuelve array|false
    public function obtenerCarta($idCarta)
    {
        try {
            $consulta = "SELECT Carta.*, Carta.Foto AS foto, Carta.id AS id_carta FROM Carta WHERE id = ?";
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
            $this->errores($e);
        }

        return false;
    }

    // Cambia los datos de una carta.
    // $idCarta (int)
    // $nombreCarta (string)
    // $mensajeCarta (string)
    // $fotoCarta (string)
    // Devuelve bool
    public function modificarCarta($idCarta, $nombreCarta, $mensajeCarta, $fotoCarta)
    {
        try {
            $consulta = "UPDATE Carta SET nombre = ?, mensaje = ?, foto = ? WHERE id = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("sssi", $nombreCarta, $mensajeCarta, $fotoCarta, $idCarta);
            $resultado = $stmt->execute();
            $stmt->close();

            return (bool)$resultado;
        } catch (mysqli_sql_exception $e) {
            $this->errores($e);
        }

        return false;
    }

    // Borra una carta por su id.
    // $idCarta (int)
    // Devuelve bool
    public function borrarCarta($idCarta)
    {
        try {
            $consulta = "DELETE FROM Carta WHERE id = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idCarta);
            $stmt->execute();
            $borradas = $stmt->affected_rows;
            $stmt->close();

            return $borradas > 0;
        } catch (mysqli_sql_exception $e) {
            $this->errores($e);
        }

        return false;
    }

    // Devuelve las cartas opuestas de una carta.
    // $idCarta (int)
    // Devuelve array|false
    public function listarCartasOpuestas($idCarta)
    {
        try {
            $consulta = "SELECT CartaOpuesta.*, CartaOpuesta.Foto AS foto, CartaOpuesta.id AS id_carta_opuesta FROM CartaOpuesta WHERE id = ?";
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
            $this->errores($e);
        }

        return false;
    }

    // Devuelve una carta opuesta por su id.
    // $idCartaOpuesta (int)
    // Devuelve array|false
    public function obtenerCartaOpuesta($idCartaOpuesta)
    {
        try {
            $consulta = "SELECT CartaOpuesta.*, CartaOpuesta.Foto AS foto, CartaOpuesta.id AS id_carta_opuesta FROM CartaOpuesta WHERE id = ?";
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
            $this->errores($e);
        }

        return false;
    }

    // Cambia los datos de una carta opuesta.
    // $idCartaOpuesta (int)
    // $nombreCarta (string)
    // $mensajeCarta (string)
    // $fotoCarta (string)
    // Devuelve bool
    public function modificarCartaOpuesta($idCartaOpuesta, $nombreCarta, $mensajeCarta, $fotoCarta)
    {
        try {
            $consulta = "UPDATE CartaOpuesta SET nombre = ?, mensaje = ?, foto = ? WHERE id = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("sssi", $nombreCarta, $mensajeCarta, $fotoCarta, $idCartaOpuesta);
            $resultado = $stmt->execute();
            $stmt->close();

            return (bool)$resultado;
        } catch (mysqli_sql_exception $e) {
            $this->errores($e);
        }

        return false;
    }

    // Borra una carta opuesta por su id.
    // $idCartaOpuesta (int)
    // Devuelve bool
    public function borrarCartaOpuesta($idCartaOpuesta)
    {
        try {
            $consulta = "DELETE FROM CartaOpuesta WHERE id = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idCartaOpuesta);
            $stmt->execute();
            $borradas = $stmt->affected_rows;
            $stmt->close();

            return $borradas > 0;
        } catch (mysqli_sql_exception $e) {
            $this->errores($e);
        }

        return false;
    }

    // Devuelve todas las dificultades ordenadas por id.
    // Devuelve array
    public function listarDificultades()
    {
        try {
            $consulta = "SELECT id AS id_dificultad, nombre, cuadricula, tiempo FROM Dificultad ORDER BY id ASC";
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
        }

        return [];
    }

    // Devuelve las cartas de una categoria con su carta opuesta, en orden aleatorio.
    // $idCategoria (int)
    // Devuelve array
    public function cartasCategoria($idCategoria)
    {
        try {
            $consulta = "SELECT
                            c.id,
                            c.nombre,
                            c.mensaje,
                            c.foto,
                            co.nombre AS nombreCartaOpuesta,
                            co.mensaje AS mensajeCartaOpuesta,
                            co.foto AS fotoCartaOpuesta
                         FROM Carta c
                         INNER JOIN CartaOpuesta co ON co.id_carta = c.id
                         WHERE c.id_categoria = ?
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
            $this->errores($e);
        }

        return [];
    }
}
