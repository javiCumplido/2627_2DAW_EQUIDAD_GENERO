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

    //devuelve en un array el resultado de una consulta preparada con enteros como parametros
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

    // ---------------- Categorias y dificultades ----------------

    // Devuelve todas las dificultades ordenadas por id.
    // Devuelve array|false
    public function listarDificultades()
    {
        try {
            return $this->consultar("SELECT Dificultad.*, Dificultad.id AS id_dificultad FROM Dificultad ORDER BY id ASC", "", []);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    // Devuelve todas las categorias ordenadas por id.
    // Devuelve array|false
    public function listarCategorias()
    {
        try {
            return $this->consultar("SELECT Categoria.*, Categoria.id AS id_categoria FROM Categoria ORDER BY id ASC", "", []);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }
    // devuelve Cuadricula y Tiempo de una dificultad.
    // $idDificultad (int)
    // Devuelve array|false
    public function obtenerDificultad($idDificultad)
    {
        try {
            $filas = $this->consultar("SELECT Dificultad.*, Dificultad.id AS id_dificultad FROM Dificultad WHERE id = ?", "i", [$idDificultad]);
            return $filas[0] ?? false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    // Devuelve las cartas de una categoria ordenadas por id.
    // $idCategoria (int)
    // Devuelve array|false
    public function listarCartasPorCategoria($idCategoria)
    {
        try {
            return $this->consultar("SELECT Carta.*, Carta.id AS id_carta FROM Carta WHERE id_categoria = ? ORDER BY id ASC", "i", [$idCategoria]);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    // ---------------- Partidas personalizadas ----------------

    //partidas creadas por un admin con el nombre de su categoria y dificultad y cuantas cartas y salas tienen
    // partidas de un admin con sus contadores; el superadmin ve las de todos los admin con el nickname de su dueño.
    // $idAdmin (int)
    // ids de las cartas que lleva hoy una partida, para dejarlas marcadas al editarla.
    // $idPartida (int)
    // Devuelve array
    public function listarIdCartasDePartida($idPartida)
    {
        try {
            return $this->consultar("SELECT id_carta FROM CartaPartida WHERE id_partida_personalizada = ?", "i", [$idPartida]);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    // $esSuperAdmin (bool)
    // Devuelve array|false
    public function listarPartidasPorAdmin($idAdmin, $esSuperAdmin = false)
    {
        try {
            $consulta = "SELECT pp.*, pp.id AS id_partida_personalizada, c.nombre AS categoria, d.nombre AS dificultad, d.cuadricula,
                                u.nickname AS nombreAdmin,
                                (SELECT COUNT(*) FROM CartaPartida cp WHERE cp.id_partida_personalizada = pp.id) AS totalCartas,
                                (SELECT COUNT(*) FROM Sala s WHERE s.id_partida_personalizada = pp.id) AS totalSalas
                         FROM PartidaPersonalizada pp
                         LEFT JOIN Categoria c ON pp.id_categoria = c.id
                         LEFT JOIN Dificultad d ON pp.id_dificultad = d.id
                         LEFT JOIN Usuario u ON u.id = pp.id_admin"
                         . ($esSuperAdmin ? "" : " WHERE pp.id_admin = ?") . "
                         ORDER BY pp.id_admin, pp.fecha_creacion DESC, pp.id DESC";
            return $this->consultar($consulta, "i", $esSuperAdmin ? [] : [$idAdmin]);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }
    // devuelve una partida con su categoria y dificultad; solo si pertenece al admin indicado (el superadmin puede ver cualquiera).
    // $idPartida (int)
    // $idAdmin (int)
    // $esSuperAdmin (bool)
    // Devuelve array|false
    public function obtenerPartidaDeAdmin($idPartida, $idAdmin, $esSuperAdmin = false)
    {
        try {
            $consulta = "SELECT pp.*, pp.id AS id_partida_personalizada, c.nombre AS categoria, d.nombre AS dificultad, d.cuadricula, d.tiempo,
                                u.nickname AS nombreAdmin
                         FROM PartidaPersonalizada pp
                         LEFT JOIN Categoria c ON pp.id_categoria = c.id
                         LEFT JOIN Dificultad d ON pp.id_dificultad = d.id
                         LEFT JOIN Usuario u ON u.id = pp.id_admin
                         WHERE pp.id = ?" . ($esSuperAdmin ? "" : " AND pp.id_admin = ?");
            $tipos = $esSuperAdmin ? "i" : "ii";
            $parametros = $esSuperAdmin ? [$idPartida] : [$idPartida, $idAdmin];
            $filas = $this->consultar($consulta, $tipos, $parametros);
            return $filas[0] ?? false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }
    // crea una partida personalizada con sus cartas en una transaccion y devuelve su id.
    // $idAdmin (int)
    // $nombre (string)
    // $descripcion (string)
    // $idCategoria (int)
    // $idDificultad (int)
    // $cartas (array)
    // Devuelve int|false
    public function guardarPartida($idAdmin, $nombre, $descripcion, $idCategoria, $idDificultad, $cartas)
    {
        try {
            $this->conexion->begin_transaction();

            $stmt = $this->conexion->prepare(
                "INSERT INTO PartidaPersonalizada (nombre, descripcion, fecha_creacion, id_admin, id_categoria, id_dificultad)
                 VALUES (?, ?, NOW(), ?, ?, ?)"
            );
            $stmt->bind_param("ssiii", $nombre, $descripcion, $idAdmin, $idCategoria, $idDificultad);
            $stmt->execute();
            $idPartida = $this->conexion->insert_id;
            $stmt->close();

            $stmt = $this->conexion->prepare("INSERT INTO CartaPartida (id_partida_personalizada, id_carta) VALUES (?, ?)");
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
    // cambia los datos y las cartas de una partida, y opcionalmente su admin dueño, en una transaccion.
    // $idPartida (int)
    // $nombre (string)
    // $descripcion (string)
    // $idCategoria (int)
    // $idDificultad (int)
    // $cartas (array)
    // $idAdminNuevo (int)
    // Devuelve bool
    public function modificarPartida($idPartida, $nombre, $descripcion, $idCategoria, $idDificultad, $cartas, $idAdminNuevo = 0)
    {
        try {
            $this->conexion->begin_transaction();

            $sql = "UPDATE PartidaPersonalizada SET nombre = ?, descripcion = ?, id_categoria = ?, id_dificultad = ?"
                 . ($idAdminNuevo > 0 ? ", id_admin = ?" : "") . " WHERE id = ?";
            $stmt = $this->conexion->prepare($sql);
            if ($idAdminNuevo > 0) {
                $stmt->bind_param("ssiiii", $nombre, $descripcion, $idCategoria, $idDificultad, $idAdminNuevo, $idPartida);
            } else {
                $stmt->bind_param("ssiii", $nombre, $descripcion, $idCategoria, $idDificultad, $idPartida);
            }
            $stmt->execute();
            $stmt->close();

            $stmt = $this->conexion->prepare("DELETE FROM CartaPartida WHERE id_partida_personalizada = ?");
            $stmt->bind_param("i", $idPartida);
            $stmt->execute();
            $stmt->close();

            $stmt = $this->conexion->prepare("INSERT INTO CartaPartida (id_partida_personalizada, id_carta) VALUES (?, ?)");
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
    // admins normales (no superadmin) con su nickname, para elegir el dueño de una partida.
    // Devuelve array|false
    public function listarAdminsNormales()
    {
        try {
            $consulta = "SELECT a.id AS id_admin, u.nickname
                         FROM Admin a
                         INNER JOIN Usuario u ON u.id = a.id
                         WHERE a.es_super_admin = 0
                         ORDER BY u.nickname";
            return $this->consultar($consulta, "", []);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }
    // borra una partida solo si pertenece al admin (el superadmin puede borrar cualquiera); sus salas se borran en cascada.
    // $idPartida (int)
    // $idAdmin (int)
    // $esSuperAdmin (bool)
    // Devuelve bool
    public function borrarPartida($idPartida, $idAdmin, $esSuperAdmin = false)
    {
        try {
            $sql = "DELETE FROM PartidaPersonalizada WHERE id = ?" . ($esSuperAdmin ? "" : " AND id_admin = ?");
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
