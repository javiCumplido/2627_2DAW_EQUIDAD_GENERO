<?php

require_once __DIR__ . "/../config/configdb.php";

class M_Sala extends Conexion
{
    public $error = "";

    private function manejarError(mysqli_sql_exception $e)
    {
        switch ($e->getCode()) {
            case 1062:
                $this->error = "Dato repetido en la base de datos";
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
            case 1146:
                $this->error = "La tabla no existe";
                break;
            case 1054:
                $this->error = "La columna no existe";
                break;
            case 1064:
                $this->error = "Error en la sintaxis SQL";
                break;
            default:
                $this->error = "Error: " . $e->getMessage();
                break;
        }
    }

    public function listarDificultades()
    {
        try {
            $resultado = $this->conexion->query("SELECT * FROM Dificultad");

            $datos = [];
            while ($fila = $resultado->fetch_assoc()) {
                $datos[] = $fila;
            }

            return $datos;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarCategorias()
    {
        try {
            $resultado = $this->conexion->query("SELECT * FROM Categoria");

            $datos = [];
            while ($fila = $resultado->fetch_assoc()) {
                $datos[] = $fila;
            }

            return $datos;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarCartasPorCategoria($idCategoria)
    {
        try {
            $stmt = $this->conexion->prepare("SELECT * FROM Cartas WHERE idCategoria = ?");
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
            return false;
        }
    }

    public function guardarSala($codigo, $idAdmin, $idDificultad, $idCategoria, $cartasSeleccionadas, $nombre = null, $descripcion = 'sin descripcion')
    {
        try {
            $this->conexion->begin_transaction();

            $nombreSala = $nombre ?: ("Sala " . $codigo);

            // 1. Creamos primero la Partida_Personalizada
            $stmtPP = $this->conexion->prepare(
                "INSERT INTO Partida_Personalizada (nombre, descripcion, fechaCreacion, idAdmin, idCategoria, idDificultad)
                 VALUES (?, ?, NOW(), ?, ?, ?)"
            );
            $stmtPP->bind_param("ssiii", $nombreSala, $descripcion, $idAdmin, $idCategoria, $idDificultad);
            $stmtPP->execute();
            $idPP = $this->conexion->insert_id;
            $stmtPP->close();

            // 2. Asociamos las cartas seleccionadas en Cartas_Partida
            $stmtCarta = $this->conexion->prepare(
                "INSERT INTO Cartas_Partida (idPartidaPersonalizada, idCarta) VALUES (?, ?)"
            );
            foreach ($cartasSeleccionadas as $idCarta) {
                $idCartaInt = (int)$idCarta;
                $stmtCarta->bind_param("ii", $idPP, $idCartaInt);
                $stmtCarta->execute();
            }
            $stmtCarta->close();

            // 3. Creamos la sala apuntando a la Partida_Personalizada
            $stmtSala = $this->conexion->prepare(
                "INSERT INTO Salas (codigo, nombre, descripcion, fechaCreacion, idPartidaPersonalizada)
                 VALUES (?, ?, ?, NOW(), ?)"
            );
            $stmtSala->bind_param("sssi", $codigo, $nombreSala, $descripcion, $idPP);
            $stmtSala->execute();
            $idSala = $this->conexion->insert_id;
            $stmtSala->close();

            $this->conexion->commit();
            return $idSala;
        } catch (mysqli_sql_exception $e) {
            $this->conexion->rollback();
            $this->manejarError($e);
            return false;
        }
    }

    public function buscarSalaPorCodigo($codigo)
    {
        try {
            $consulta = "SELECT s.*, pp.idAdmin, pp.idCategoria, pp.idDificultad
                         FROM Salas s
                         INNER JOIN Partida_Personalizada pp ON s.idPartidaPersonalizada = pp.idPartidaPersonalizada
                         WHERE s.codigo = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("s", $codigo);
            $stmt->execute();

            $resultado = $stmt->get_result();
            $sala = $resultado->fetch_assoc();
            $stmt->close();

            return $sala ?: false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function obtenerSalaPorId($idSala)
    {
        try {
            $consulta = "SELECT s.*, pp.idAdmin, pp.idCategoria, pp.idDificultad
                         FROM Salas s
                         INNER JOIN Partida_Personalizada pp ON s.idPartidaPersonalizada = pp.idPartidaPersonalizada
                         WHERE s.idSala = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idSala);
            $stmt->execute();

            $resultado = $stmt->get_result();
            $sala = $resultado->fetch_assoc();
            $stmt->close();

            return $sala ?: false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarJugadoresSala($idSala)
    {
        try {
            $consulta = "SELECT DISTINCT hp.idJugador, u.Nickname
                         FROM Historial_Partida hp
                         INNER JOIN Jugador j ON hp.idJugador = j.idJugador
                         INNER JOIN Usuario u ON j.idJugador = u.idUsuario
                         WHERE hp.idSala = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idSala);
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

    public function modificarCodigoSala($idSala, $nuevoCodigo)
    {
        try {
            $stmt = $this->conexion->prepare("UPDATE Salas SET codigo = ? WHERE idSala = ?");
            $stmt->bind_param("si", $nuevoCodigo, $idSala);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarCartasSala($idSala)
    {
        try {
            $consulta = "SELECT c.*, co.idCartaOpuesta, co.Nombre AS nombreOpuesta, co.Mensaje AS mensajeOpuesta, co.Foto AS fotoOpuesta
                         FROM Salas s
                         INNER JOIN Cartas_Partida cp ON s.idPartidaPersonalizada = cp.idPartidaPersonalizada
                         INNER JOIN Cartas c ON cp.idCarta = c.idCarta
                         INNER JOIN Cartas_Opuestas co ON c.idCarta = co.idCarta
                         WHERE s.idSala = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idSala);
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

    public function listarSalasPorAdmin($idAdmin)
    {
        try {
            $consulta = "SELECT s.*, pp.idCategoria, pp.idDificultad,
                                c.Nombre AS categoria, d.Nombre AS dificultad,
                                (SELECT COUNT(DISTINCT hp.idJugador) FROM Historial_Partida hp WHERE hp.idSala = s.idSala) AS totalJugadores
                         FROM Salas s
                         INNER JOIN Partida_Personalizada pp ON s.idPartidaPersonalizada = pp.idPartidaPersonalizada
                         LEFT JOIN Categoria c ON pp.idCategoria = c.idCategoria
                         LEFT JOIN Dificultad d ON pp.idDificultad = d.idDificultad
                         WHERE pp.idAdmin = ?
                         ORDER BY s.idSala DESC";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idAdmin);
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

    public function actualizarSala($idSala, $idAdmin, $idDificultad, $idCategoria)
    {
        try {
            $consulta = "UPDATE Partida_Personalizada pp
                         INNER JOIN Salas s ON s.idPartidaPersonalizada = pp.idPartidaPersonalizada
                         SET pp.idDificultad = ?, pp.idCategoria = ?
                         WHERE s.idSala = ? AND pp.idAdmin = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("iiii", $idDificultad, $idCategoria, $idSala, $idAdmin);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function borrarSala($idSala, $idAdmin)
    {
        try {
            $consulta = "DELETE s FROM Salas s
                         INNER JOIN Partida_Personalizada pp ON s.idPartidaPersonalizada = pp.idPartidaPersonalizada
                         WHERE s.idSala = ? AND pp.idAdmin = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("ii", $idSala, $idAdmin);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }
}
