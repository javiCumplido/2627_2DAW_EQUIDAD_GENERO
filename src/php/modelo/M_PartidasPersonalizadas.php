<?php

require_once __DIR__ . "/../config/configdb.php";

class M_PartidasPersonalizadas extends Conexion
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

    private function consultar($consulta, $tipos, $parametros)
    {
        $stmt = $this->conexion->prepare($consulta);
        if ($parametros) {
            $stmt->bind_param($tipos, ...$parametros);
        }
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $datos[] = $fila;
        }
        $stmt->close();
        return $datos;
    }

    public function listarDificultades()
    {
        try {
            return $this->consultar("SELECT idDificultad AS id_dificultad, Nombre AS nombre, Cuadricula AS cuadricula, Tiempo AS tiempo FROM dificultad ORDER BY idDificultad ASC", "", []);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarCategorias()
    {
        try {
            return $this->consultar("SELECT idCategoria AS id_categoria, Nombre AS nombre FROM categoria ORDER BY idCategoria ASC", "", []);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function obtenerDificultad($idDificultad)
    {
        try {
            $filas = $this->consultar("SELECT idDificultad AS id_dificultad, Nombre AS nombre, Cuadricula AS cuadricula, Tiempo AS tiempo FROM dificultad WHERE idDificultad = ?", "i", [$idDificultad]);
            return $filas[0] ?? false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarCartasPorCategoria($idCategoria)
    {
        try {
            return $this->consultar("SELECT idCarta AS id_carta, Nombre AS nombre, Mensaje AS mensaje, Foto AS foto, idCategoria FROM cartas WHERE idCategoria = ? ORDER BY idCarta ASC", "i", [$idCategoria]);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarIdCartasDePartida($idPartida)
    {
        try {
            return $this->consultar("SELECT idCarta AS id_carta FROM cartas_partida WHERE idPartidaPersonalizada = ?", "i", [$idPartida]);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarPartidasPorAdmin($idAdmin, $esSuperAdmin = false)
    {
        try {
            $consulta = "SELECT pp.*, pp.idPartidaPersonalizada AS id_partida_personalizada, pp.fechaCreacion AS fecha_creacion,
                                c.Nombre AS categoria, d.Nombre AS dificultad, d.Cuadricula AS cuadricula,
                                u.Nickname AS nombreAdmin,
                                (SELECT COUNT(*) FROM cartas_partida cp WHERE cp.idPartidaPersonalizada = pp.idPartidaPersonalizada) AS totalCartas,
                                (SELECT COUNT(*) FROM salas s WHERE s.idPartidaPersonalizada = pp.idPartidaPersonalizada) AS totalSalas
                         FROM partida_personalizada pp
                         LEFT JOIN categoria c ON pp.idCategoria = c.idCategoria
                         LEFT JOIN dificultad d ON pp.idDificultad = d.idDificultad
                         LEFT JOIN usuario u ON u.idUsuario = pp.idAdmin"
                         . ($esSuperAdmin ? "" : " WHERE pp.idAdmin = ?") . "
                         ORDER BY pp.idAdmin, pp.fechaCreacion DESC, pp.idPartidaPersonalizada DESC";
            return $this->consultar($consulta, "i", $esSuperAdmin ? [] : [$idAdmin]);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function obtenerPartidaDeAdmin($idPartida, $idAdmin, $esSuperAdmin = false)
    {
        try {
            $consulta = "SELECT pp.*, pp.idPartidaPersonalizada AS id_partida_personalizada, pp.idAdmin AS id_admin,
                                c.Nombre AS categoria, d.Nombre AS dificultad, d.Cuadricula AS cuadricula, d.Tiempo AS tiempo,
                                u.Nickname AS nombreAdmin
                         FROM partida_personalizada pp
                         LEFT JOIN categoria c ON pp.idCategoria = c.idCategoria
                         LEFT JOIN dificultad d ON pp.idDificultad = d.idDificultad
                         LEFT JOIN usuario u ON u.idUsuario = pp.idAdmin
                         WHERE pp.idPartidaPersonalizada = ?" . ($esSuperAdmin ? "" : " AND pp.idAdmin = ?");
            $tipos = $esSuperAdmin ? "i" : "ii";
            $parametros = $esSuperAdmin ? [$idPartida] : [$idPartida, $idAdmin];
            $filas = $this->consultar($consulta, $tipos, $parametros);
            return $filas[0] ?? false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function guardarPartida($idAdmin, $nombre, $descripcion, $idCategoria, $idDificultad, $cartas)
    {
        try {
            $this->conexion->begin_transaction();

            $descripcion = $descripcion ?? 'sin descripcion';

            $stmt = $this->conexion->prepare(
                "INSERT INTO partida_personalizada (nombre, descripcion, fechaCreacion, idAdmin, idCategoria, idDificultad)
                 VALUES (?, ?, NOW(), ?, ?, ?)"
            );
            $stmt->bind_param("ssiii", $nombre, $descripcion, $idAdmin, $idCategoria, $idDificultad);
            $stmt->execute();
            $idPartida = $this->conexion->insert_id;
            $stmt->close();

            $stmt = $this->conexion->prepare("INSERT INTO cartas_partida (idPartidaPersonalizada, idCarta) VALUES (?, ?)");
            foreach ($cartas as $idCarta) {
                $idCarta = (int) $idCarta;
                $stmt->bind_param("ii", $idPartida, $idCarta);
                $stmt->execute();
            }
            $stmt->close();

            $this->conexion->commit();
            return $idPartida;
        } catch (mysqli_sql_exception $e) {
            $this->conexion->rollback();
            $this->manejarError($e);
            return false;
        }
    }

    public function modificarPartida($idPartida, $nombre, $descripcion, $idCategoria, $idDificultad, $cartas, $idAdminNuevo = 0)
    {
        try {
            $this->conexion->begin_transaction();

            $descripcion = $descripcion ?? 'sin descripcion';

            $sql = "UPDATE partida_personalizada SET nombre = ?, descripcion = ?, idCategoria = ?, idDificultad = ?"
                 . ($idAdminNuevo > 0 ? ", idAdmin = ?" : "") . " WHERE idPartidaPersonalizada = ?";
            $stmt = $this->conexion->prepare($sql);
            if ($idAdminNuevo > 0) {
                $stmt->bind_param("ssiiii", $nombre, $descripcion, $idCategoria, $idDificultad, $idAdminNuevo, $idPartida);
            } else {
                $stmt->bind_param("ssiii", $nombre, $descripcion, $idCategoria, $idDificultad, $idPartida);
            }
            $stmt->execute();
            $stmt->close();

            $stmt = $this->conexion->prepare("DELETE FROM cartas_partida WHERE idPartidaPersonalizada = ?");
            $stmt->bind_param("i", $idPartida);
            $stmt->execute();
            $stmt->close();

            $stmt = $this->conexion->prepare("INSERT INTO cartas_partida (idPartidaPersonalizada, idCarta) VALUES (?, ?)");
            foreach ($cartas as $idCarta) {
                $idCarta = (int) $idCarta;
                $stmt->bind_param("ii", $idPartida, $idCarta);
                $stmt->execute();
            }
            $stmt->close();

            $this->conexion->commit();
            return true;
        } catch (mysqli_sql_exception $e) {
            $this->conexion->rollback();
            $this->manejarError($e);
            return false;
        }
    }

    public function listarAdminsNormales()
    {
        try {
            $consulta = "SELECT a.idAdmin AS id_admin, u.Nickname AS nickname
                         FROM admin a
                         INNER JOIN usuario u ON u.idUsuario = a.idAdmin
                         WHERE (a.SuperAdmin + 0) = 0
                         ORDER BY u.Nickname";
            return $this->consultar($consulta, "", []);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function borrarPartida($idPartida, $idAdmin, $esSuperAdmin = false)
    {
        try {
            $sql = "DELETE FROM partida_personalizada WHERE idPartidaPersonalizada = ?" . ($esSuperAdmin ? "" : " AND idAdmin = ?");
            $stmt = $this->conexion->prepare($sql);
            if ($esSuperAdmin) {
                $stmt->bind_param("i", $idPartida);
            } else {
                $stmt->bind_param("ii", $idPartida, $idAdmin);
            }
            $stmt->execute();
            $borradas = $stmt->affected_rows;
            $stmt->close();
            return $borradas > 0;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }
}