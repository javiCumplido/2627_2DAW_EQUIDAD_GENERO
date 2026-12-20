<?php

require_once __DIR__ . "/../config/configdb.php";

class M_PartidasPersonalizadas extends Conexion
{
    public string $error = "";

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

    public function listarCategorias()
    {
        $this->error = "";
        try {
            $sql = "SELECT idCategoria AS id_categoria, Nombre AS nombre
                    FROM categoria
                    ORDER BY Nombre ASC, idCategoria ASC";
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();
            $res = $stmt->get_result();

            $datos = [];
            while ($fila = $res->fetch_assoc()) {
                $datos[] = $fila;
            }
            $stmt->close();

            return $datos;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarDificultades()
    {
        $this->error = "";
        try {
            $sql = "SELECT idDificultad AS id_dificultad, Nombre AS nombre, Cuadricula AS cuadricula, Tiempo AS tiempo
                    FROM dificultad
                    ORDER BY idDificultad ASC";
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();
            $res = $stmt->get_result();

            $datos = [];
            while ($fila = $res->fetch_assoc()) {
                $datos[] = $fila;
            }
            $stmt->close();

            return $datos;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function obtenerDificultad($idDificultad)
    {
        $this->error = "";
        try {
            $sql = "SELECT idDificultad AS id_dificultad, Nombre AS nombre, Cuadricula AS cuadricula, Tiempo AS tiempo
                    FROM dificultad
                    WHERE idDificultad = ?
                    LIMIT 1";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param("i", $idDificultad);
            $stmt->execute();
            $fila = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            return $fila ?: false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarCartasPorCategoria($idCategoria)
    {
        $this->error = "";
        try {
            $sql = "SELECT c.idCarta AS id_carta, c.idCategoria AS id_categoria, c.Nombre AS nombre, c.Mensaje AS mensaje, c.Foto AS foto
                    FROM cartas c
                    WHERE c.idCategoria = ?
                      AND EXISTS (SELECT 1 FROM cartas_opuestas co WHERE co.idCarta = c.idCarta)
                    ORDER BY c.idCarta ASC";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param("i", $idCategoria);
            $stmt->execute();
            $res = $stmt->get_result();

            $datos = [];
            while ($fila = $res->fetch_assoc()) {
                $datos[] = $fila;
            }
            $stmt->close();

            return $datos;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarAdminsNormales()
    {
        $this->error = "";
        try {
            $sql = "SELECT u.idUsuario AS id_admin, u.Nickname AS nickname
                    FROM admin a
                    INNER JOIN usuario u ON a.idAdmin = u.idUsuario
                    WHERE a.SuperAdmin = 0
                    ORDER BY u.Nickname ASC, u.idUsuario ASC";
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();
            $res = $stmt->get_result();

            $datos = [];
            while ($fila = $res->fetch_assoc()) {
                $datos[] = $fila;
            }
            $stmt->close();

            return $datos;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarPartidasPorAdmin($idAdmin, $esSuperAdmin = false)
    {
        $this->error = "";
        try {
            $sql = "SELECT pp.idPartidaPersonalizada AS id_partida_personalizada,
                           pp.nombre,
                           pp.descripcion,
                           pp.fechaCreacion AS fecha_creacion,
                           pp.idAdmin AS id_admin,
                           pp.idCategoria AS id_categoria,
                           pp.idDificultad AS id_dificultad,
                           u.Nickname AS nombreAdmin,
                           c.Nombre AS categoria,
                           d.Nombre AS dificultad,
                           (SELECT COUNT(*) FROM cartas_partida cp WHERE cp.idPartidaPersonalizada = pp.idPartidaPersonalizada) AS totalCartas,
                           (SELECT COUNT(*) FROM salas s WHERE s.idPartidaPersonalizada = pp.idPartidaPersonalizada) AS totalSalas
                    FROM partida_personalizada pp
                    LEFT JOIN usuario u ON pp.idAdmin = u.idUsuario
                    LEFT JOIN categoria c ON pp.idCategoria = c.idCategoria
                    LEFT JOIN dificultad d ON pp.idDificultad = d.idDificultad";

            if (!$esSuperAdmin) {
                $sql .= " WHERE pp.idAdmin = ?";
            }
            $sql .= " ORDER BY pp.idPartidaPersonalizada DESC";

            $stmt = $this->conexion->prepare($sql);
            if (!$esSuperAdmin) {
                $stmt->bind_param("i", $idAdmin);
            }
            $stmt->execute();
            $res = $stmt->get_result();

            $datos = [];
            while ($fila = $res->fetch_assoc()) {
                $datos[] = $fila;
            }
            $stmt->close();

            return $datos;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function obtenerPartidaDeAdmin($idPartida, $idAdmin, $esSuperAdmin = false)
    {
        $this->error = "";
        try {
            $sql = "SELECT pp.idPartidaPersonalizada AS id_partida_personalizada,
                           pp.nombre,
                           pp.descripcion,
                           pp.fechaCreacion AS fecha_creacion,
                           pp.idAdmin AS id_admin,
                           pp.idCategoria AS id_categoria,
                           pp.idDificultad AS id_dificultad,
                           u.Nickname AS nombreAdmin,
                           c.Nombre AS categoria,
                           d.Nombre AS dificultad
                    FROM partida_personalizada pp
                    LEFT JOIN usuario u ON pp.idAdmin = u.idUsuario
                    LEFT JOIN categoria c ON pp.idCategoria = c.idCategoria
                    LEFT JOIN dificultad d ON pp.idDificultad = d.idDificultad
                    WHERE pp.idPartidaPersonalizada = ?";

            if (!$esSuperAdmin) {
                $sql .= " AND pp.idAdmin = ?";
            }
            $sql .= " LIMIT 1";

            $stmt = $this->conexion->prepare($sql);
            if ($esSuperAdmin) {
                $stmt->bind_param("i", $idPartida);
            } else {
                $stmt->bind_param("ii", $idPartida, $idAdmin);
            }
            $stmt->execute();
            $fila = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            return $fila ?: false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarIdCartasDePartida($idPartida)
    {
        $this->error = "";
        try {
            $sql = "SELECT idCarta AS id_carta
                    FROM cartas_partida
                    WHERE idPartidaPersonalizada = ?
                    ORDER BY idCarta ASC";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param("i", $idPartida);
            $stmt->execute();
            $res = $stmt->get_result();

            $datos = [];
            while ($fila = $res->fetch_assoc()) {
                $datos[] = $fila;
            }
            $stmt->close();

            return $datos;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function guardarPartida($idAdmin, $nombre, $descripcion, $idCategoria, $idDificultad, array $cartas)
    {
        $this->error = "";
        try {
            $this->conexion->begin_transaction();

            $stmt = $this->conexion->prepare(
                "INSERT INTO partida_personalizada (nombre, descripcion, fechaCreacion, idAdmin, idCategoria, idDificultad)
                 VALUES (?, ?, NOW(), ?, ?, ?)"
            );
            $stmt->bind_param("ssiii", $nombre, $descripcion, $idAdmin, $idCategoria, $idDificultad);
            $stmt->execute();
            $idPartida = (int) $this->conexion->insert_id;
            $stmt->close();

            $stmtCarta = $this->conexion->prepare(
                "INSERT INTO cartas_partida (idPartidaPersonalizada, idCarta) VALUES (?, ?)"
            );
            foreach ($cartas as $idCarta) {
                $idCartaInt = (int) $idCarta;
                $stmtCarta->bind_param("ii", $idPartida, $idCartaInt);
                $stmtCarta->execute();
            }
            $stmtCarta->close();

            $this->conexion->commit();
            return $idPartida;
        } catch (mysqli_sql_exception $e) {
            $this->conexion->rollback();
            $this->manejarError($e);
            return false;
        }
    }

    public function modificarPartida($idPartida, $nombre, $descripcion, $idCategoria, $idDificultad, array $cartas, $idAdminNuevo = 0)
    {
        $this->error = "";
        try {
            $this->conexion->begin_transaction();

            if ((int) $idAdminNuevo > 0) {
                $idAdminInt = (int) $idAdminNuevo;
                $stmt = $this->conexion->prepare(
                    "UPDATE partida_personalizada
                     SET nombre = ?, descripcion = ?, idCategoria = ?, idDificultad = ?, idAdmin = ?
                     WHERE idPartidaPersonalizada = ?"
                );
                $stmt->bind_param("ssiiii", $nombre, $descripcion, $idCategoria, $idDificultad, $idAdminInt, $idPartida);
            } else {
                $stmt = $this->conexion->prepare(
                    "UPDATE partida_personalizada
                     SET nombre = ?, descripcion = ?, idCategoria = ?, idDificultad = ?
                     WHERE idPartidaPersonalizada = ?"
                );
                $stmt->bind_param("ssiii", $nombre, $descripcion, $idCategoria, $idDificultad, $idPartida);
            }
            $stmt->execute();
            $stmt->close();

            $stmtDel = $this->conexion->prepare("DELETE FROM cartas_partida WHERE idPartidaPersonalizada = ?");
            $stmtDel->bind_param("i", $idPartida);
            $stmtDel->execute();
            $stmtDel->close();

            $stmtCarta = $this->conexion->prepare(
                "INSERT INTO cartas_partida (idPartidaPersonalizada, idCarta) VALUES (?, ?)"
            );
            foreach ($cartas as $idCarta) {
                $idCartaInt = (int) $idCarta;
                $stmtCarta->bind_param("ii", $idPartida, $idCartaInt);
                $stmtCarta->execute();
            }
            $stmtCarta->close();

            $this->conexion->commit();
            return true;
        } catch (mysqli_sql_exception $e) {
            $this->conexion->rollback();
            $this->manejarError($e);
            return false;
        }
    }

    public function borrarPartida($idPartida, $idAdmin, $esSuperAdmin = false)
    {
        $this->error = "";
        try {
            $this->conexion->begin_transaction();

            $sqlCheck = "SELECT idPartidaPersonalizada FROM partida_personalizada WHERE idPartidaPersonalizada = ?"
                . ($esSuperAdmin ? "" : " AND idAdmin = ?");
            $stmtCheck = $this->conexion->prepare($sqlCheck);
            if ($esSuperAdmin) {
                $stmtCheck->bind_param("i", $idPartida);
            } else {
                $stmtCheck->bind_param("ii", $idPartida, $idAdmin);
            }
            $stmtCheck->execute();
            $existe = $stmtCheck->get_result()->fetch_assoc();
            $stmtCheck->close();

            if (!$existe) {
                $this->conexion->rollback();
                $this->error = "La partida no existe o no pertenece a este administrador";
                return false;
            }

            $stmtHist = $this->conexion->prepare(
                "DELETE hp FROM historial_partida hp
                 INNER JOIN salas s ON hp.idSala = s.idSala
                 WHERE s.idPartidaPersonalizada = ?"
            );
            $stmtHist->bind_param("i", $idPartida);
            $stmtHist->execute();
            $stmtHist->close();

            $stmtSalas = $this->conexion->prepare("DELETE FROM salas WHERE idPartidaPersonalizada = ?");
            $stmtSalas->bind_param("i", $idPartida);
            $stmtSalas->execute();
            $stmtSalas->close();

            $stmtCartas = $this->conexion->prepare("DELETE FROM cartas_partida WHERE idPartidaPersonalizada = ?");
            $stmtCartas->bind_param("i", $idPartida);
            $stmtCartas->execute();
            $stmtCartas->close();

            $stmtPartida = $this->conexion->prepare("DELETE FROM partida_personalizada WHERE idPartidaPersonalizada = ?");
            $stmtPartida->bind_param("i", $idPartida);
            $stmtPartida->execute();
            $stmtPartida->close();

            $this->conexion->commit();
            return true;
        } catch (mysqli_sql_exception $e) {
            $this->conexion->rollback();
            $this->manejarError($e);
            return false;
        }
    }
}