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

    public function listarDificultades()
    {
        try {
            return $this->consultar("SELECT * FROM dificultad ORDER BY idDificultad ASC", "", []);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarCategorias()
    {
        try {
            return $this->consultar("SELECT * FROM categoria ORDER BY idCategoria ASC", "", []);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    //devuelve Cuadricula y Tiempo de una dificultad
    public function obtenerDificultad($idDificultad)
    {
        try {
            $filas = $this->consultar("SELECT * FROM dificultad WHERE idDificultad = ?", "i", [$idDificultad]);
            return $filas[0] ?? false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarCartasPorCategoria($idCategoria)
    {
        try {
            return $this->consultar("SELECT * FROM cartas WHERE idCategoria = ? ORDER BY idCarta ASC", "i", [$idCategoria]);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    // ---------------- Partidas personalizadas ----------------

    //partidas creadas por un admin con el nombre de su categoria y dificultad y cuantas cartas y salas tienen
    //partidas de un admin con sus contadores; el superadmin ve las de todos los admin con el nickname de su dueño
    public function listarPartidasPorAdmin($idAdmin, $esSuperAdmin = false)
    {
        try {
            $consulta = "SELECT pp.*, c.Nombre AS categoria, d.Nombre AS dificultad, d.Cuadricula,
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

    //devuelve una partida con su categoria y dificultad; solo si pertenece al admin indicado (el superadmin puede ver cualquiera)
    public function obtenerPartidaDeAdmin($idPartida, $idAdmin, $esSuperAdmin = false)
    {
        try {
            $consulta = "SELECT pp.*, c.Nombre AS categoria, d.Nombre AS dificultad, d.Cuadricula, d.Tiempo,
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

    //crea una partida personalizada con sus cartas en una transaccion y devuelve su id
    public function guardarPartida($idAdmin, $nombre, $descripcion, $idCategoria, $idDificultad, $cartas)
    {
        try {
            $this->conexion->begin_transaction();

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

    //cambia los datos y las cartas de una partida, y opcionalmente su admin dueño, en una transaccion
    public function modificarPartida($idPartida, $nombre, $descripcion, $idCategoria, $idDificultad, $cartas, $idAdminNuevo = 0)
    {
        try {
            $this->conexion->begin_transaction();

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

    //admins normales (no superadmin) con su nickname, para elegir el dueño de una partida
    public function listarAdminsNormales()
    {
        try {
            $consulta = "SELECT a.idAdmin, u.Nickname
                         FROM admin a
                         INNER JOIN usuario u ON u.idUsuario = a.idAdmin
                         WHERE a.SuperAdmin = 0
                         ORDER BY u.Nickname";
            return $this->consultar($consulta, "", []);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    //borra una partida solo si pertenece al admin (el superadmin puede borrar cualquiera); sus salas se borran en cascada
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

    // ---------------- Salas ----------------

    //crea una sala nueva para una partida del admin con un codigo unico de 6 caracteres y devuelve su id
    public function crearSala($idPartida, $idAdmin, $esSuperAdmin = false)
    {
        $partida = $this->obtenerPartidaDeAdmin($idPartida, $idAdmin, $esSuperAdmin);
        if (!$partida) {
            $this->error = "La partida no existe o no pertenece a este administrador";
            return false;
        }

        for ($intento = 0; $intento < 5; $intento++) {
            $codigo = strtoupper(substr(md5(uniqid((string) rand(), true)), 0, 6));
            try {
                $stmt = $this->conexion->prepare(
                    "INSERT INTO salas (codigo, nombre, descripcion, fechaCreacion, idPartidaPersonalizada)
                     VALUES (?, ?, ?, NOW(), ?)"
                );
                $stmt->bind_param("sssi", $codigo, $partida['nombre'], $partida['descripcion'], $idPartida);
                $stmt->execute();
                $idSala = $this->conexion->insert_id;
                $stmt->close();
                return $idSala;
            } catch (mysqli_sql_exception $e) {
                if ($e->getCode() !== 1062) {
                    $this->manejarError($e);
                    return false;
                }
            }
        }

        $this->error = "No se ha podido generar un código único para la sala";
        return false;
    }

    public function buscarSalaPorCodigo($codigo)
    {
        try {
            $consulta = "SELECT s.*, pp.idAdmin, pp.nombre AS nombrePartida, pp.idCategoria, pp.idDificultad
                         FROM salas s
                         INNER JOIN partida_personalizada pp ON s.idPartidaPersonalizada = pp.idPartidaPersonalizada
                         WHERE s.codigo = ?";
            $filas = $this->consultar($consulta, "s", [$codigo]);
            return $filas[0] ?? false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function obtenerSalaPorId($idSala)
    {
        try {
            $consulta = "SELECT s.*, pp.idAdmin, pp.nombre AS nombrePartida, pp.idCategoria, pp.idDificultad,
                                c.Nombre AS categoria, d.Nombre AS dificultad, d.Tiempo
                         FROM salas s
                         INNER JOIN partida_personalizada pp ON s.idPartidaPersonalizada = pp.idPartidaPersonalizada
                         LEFT JOIN categoria c ON pp.idCategoria = c.idCategoria
                         LEFT JOIN dificultad d ON pp.idDificultad = d.idDificultad
                         WHERE s.idSala = ?";
            $filas = $this->consultar($consulta, "i", [$idSala]);
            return $filas[0] ?? false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    //las cartas de la partida a la que pertenece la sala, con su carta opuesta
    public function listarCartasSala($idSala)
    {
        try {
            $consulta = "SELECT c.idCarta, c.Nombre, c.Mensaje, c.Foto,
                                co.Nombre AS nombreOpuesta, co.Mensaje AS mensajeOpuesta, co.Foto AS fotoOpuesta
                         FROM salas s
                         INNER JOIN cartas_partida cp ON s.idPartidaPersonalizada = cp.idPartidaPersonalizada
                         INNER JOIN cartas c ON cp.idCarta = c.idCarta
                         INNER JOIN cartas_opuestas co ON c.idCarta = co.idCarta
                         WHERE s.idSala = ?";
            return $this->consultar($consulta, "i", [$idSala]);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    //salas de las partidas de un admin con su partida y cuantos jugadores las han jugado; con idPartida > 0 solo las de esa partida
    public function listarSalasPorAdmin($idAdmin, $idPartida = 0, $esSuperAdmin = false)
    {
        try {
            $consulta = "SELECT s.*, pp.nombre AS nombrePartida, pp.idAdmin, u.Nickname AS nombreAdmin,
                                c.Nombre AS categoria, d.Nombre AS dificultad,
                                (SELECT COUNT(*) FROM historial_partida hp WHERE hp.idSala = s.idSala) AS totalJugadores,
                                (SELECT COUNT(*) FROM historial_partida hp WHERE hp.idSala = s.idSala AND hp.Estado = 'TERMINADA') AS totalTerminadas
                         FROM salas s
                         INNER JOIN partida_personalizada pp ON s.idPartidaPersonalizada = pp.idPartidaPersonalizada
                         LEFT JOIN categoria c ON pp.idCategoria = c.idCategoria
                         LEFT JOIN dificultad d ON pp.idDificultad = d.idDificultad
                         LEFT JOIN usuario u ON u.idUsuario = pp.idAdmin
                         WHERE " . ($esSuperAdmin ? "1 = 1" : "pp.idAdmin = ?") . ($idPartida > 0 ? " AND pp.idPartidaPersonalizada = ?" : "") . "
                         ORDER BY s.idSala DESC";
            $condiciones = $esSuperAdmin ? [] : [$idAdmin];
            if ($idPartida > 0) {
                $condiciones[] = $idPartida;
            }
            $tipos = str_repeat("i", count($condiciones));
            return $this->consultar($consulta, $tipos, $condiciones);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    //borra una sala solo si su partida pertenece al admin (el superadmin puede borrar cualquiera)
    public function borrarSala($idSala, $idAdmin, $esSuperAdmin = false)
    {
        try {
            $sql = "DELETE s FROM salas s
                 INNER JOIN partida_personalizada pp ON s.idPartidaPersonalizada = pp.idPartidaPersonalizada
                 WHERE s.idSala = ?" . ($esSuperAdmin ? "" : " AND pp.idAdmin = ?");
            $stmt = $this->conexion->prepare($sql);
            if ($esSuperAdmin) {
                $stmt->bind_param("i", $idSala);
            } else {
                $stmt->bind_param("ii", $idSala, $idAdmin);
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

    // ---------------- Historial ----------------

    //registra al jugador en la sala creando su partida en el historial (PAUSADA) con la categoria y dificultad de la partida personalizada
    //devuelve ['idPartida' => id de la fila de historial, 'estado' => estado]; si ya la termino, no se vuelve a crear
    public function registrarJugadorEnSala($idJugador, $idSala)
    {
        try {
            $filas = $this->consultar(
                "SELECT idPartida, Estado FROM historial_partida WHERE idJugador = ? AND idSala = ?",
                "ii",
                [$idJugador, $idSala]
            );
            if (isset($filas[0])) {
                return ['idPartida' => (int) $filas[0]['idPartida'], 'estado' => $filas[0]['Estado']];
            }

            $sala = $this->obtenerSalaPorId($idSala);
            if (!$sala) {
                $this->error = "La sala no existe";
                return false;
            }

            $tiempoTotal = (int) $sala['Tiempo'];
            $stmt = $this->conexion->prepare(
                "INSERT INTO historial_partida (FechaHora, Puntuacion, Vidas, TiempoTotal, TiempoRestante, Fallos, Estado, idJugador, idCategoria, idDificultad, idSala)
                 VALUES (NOW(), 0, 0, ?, ?, 0, 'PAUSADA', ?, ?, ?, ?)"
            );
            $stmt->bind_param("iiiiii", $tiempoTotal, $tiempoTotal, $idJugador, $sala['idCategoria'], $sala['idDificultad'], $idSala);
            $stmt->execute();
            $idPartida = $this->conexion->insert_id;
            $stmt->close();

            return ['idPartida' => (int) $idPartida, 'estado' => 'PAUSADA'];
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    //dice si un jugador tiene una partida de la sala pendiente de terminar (PAUSADA), para dejarle cargar su tablero
    public function tieneHistorialPendiente($idJugador, $idSala)
    {
        try {
            $consulta = "SELECT idPartida FROM historial_partida WHERE idJugador = ? AND idSala = ? AND Estado = 'PAUSADA'";
            return count($this->consultar($consulta, "ii", [$idJugador, $idSala])) > 0;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    //marca como TERMINADA la partida del historial de un jugador en una sala con sus puntos, tiempo restante y fallos
    public function terminarPartida($idPartida, $idJugador, $puntos, $tiempoRestante, $fallos)
    {
        try {
            $stmt = $this->conexion->prepare(
                "UPDATE historial_partida
                 SET Puntuacion = ?, TiempoRestante = ?, Fallos = ?, Estado = 'TERMINADA', FechaHora = NOW()
                 WHERE idPartida = ? AND idJugador = ? AND Estado = 'PAUSADA'"
            );
            $stmt->bind_param("iiiii", $puntos, $tiempoRestante, $fallos, $idPartida, $idJugador);
            $stmt->execute();
            $cambiadas = $stmt->affected_rows;
            $stmt->close();
            return $cambiadas > 0;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    //el historial de una sala: cada jugador con su nickname, estado y resultados
    public function listarHistorialSala($idSala)
    {
        try {
            $consulta = "SELECT hp.*, u.Nickname
                         FROM historial_partida hp
                         INNER JOIN usuario u ON hp.idJugador = u.idUsuario
                         WHERE hp.idSala = ?
                         ORDER BY hp.Estado ASC, hp.Puntuacion DESC, hp.idPartida ASC";
            return $this->consultar($consulta, "i", [$idSala]);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    // ---------------- Estadisticas de grupos ----------------

    //ranking de una sala: solo partidas terminadas, ordenadas por puntos, menos fallos y mas tiempo restante
    public function listarRankingSala($idSala)
    {
        try {
            $consulta = "SELECT hp.idJugador, hp.Puntuacion, hp.TiempoRestante, hp.Fallos, hp.FechaHora, u.Nickname, u.foto
                         FROM historial_partida hp
                         INNER JOIN usuario u ON hp.idJugador = u.idUsuario
                         WHERE hp.idSala = ? AND hp.Estado = 'TERMINADA'
                         ORDER BY hp.Puntuacion DESC, hp.Fallos ASC, hp.TiempoRestante DESC, hp.FechaHora ASC";
            return $this->consultar($consulta, "i", [$idSala]);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    //las salas en las que un jugador tiene partida en el historial, con su partida y cuantos jugadores la terminaron
    public function listarSalasDeJugador($idJugador)
    {
        try {
            $consulta = "SELECT s.*, pp.nombre AS nombrePartida,
                                c.Nombre AS categoria, d.Nombre AS dificultad,
                                (SELECT COUNT(*) FROM historial_partida h WHERE h.idSala = s.idSala AND h.Estado = 'TERMINADA') AS totalTerminadas
                         FROM historial_partida hp
                         INNER JOIN salas s ON s.idSala = hp.idSala
                         INNER JOIN partida_personalizada pp ON s.idPartidaPersonalizada = pp.idPartidaPersonalizada
                         LEFT JOIN categoria c ON pp.idCategoria = c.idCategoria
                         LEFT JOIN dificultad d ON pp.idDificultad = d.idDificultad
                         WHERE hp.idJugador = ?
                         GROUP BY s.idSala
                         ORDER BY MAX(hp.idPartida) DESC";
            return $this->consultar($consulta, "i", [$idJugador]);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    //el mejor resultado de cada sala en la que ha jugado el jugador (una fila por sala), con su partida y cuantos la terminaron
    public function listarMejoresPorSala($idJugador)
    {
        try {
            $consulta = "SELECT pp.nombre AS nombrePartida, pp.idAdmin, s.idSala, s.codigo,
                                u.Nickname AS mejorJugador, u.foto AS fotoMejor, hp.Puntuacion, hp.TiempoRestante, hp.Fallos, hp.FechaHora,
                                (SELECT COUNT(*) FROM historial_partida h WHERE h.idSala = s.idSala AND h.Estado = 'TERMINADA') AS totalTerminadas
                         FROM historial_partida hp
                         INNER JOIN salas s ON s.idSala = hp.idSala
                         INNER JOIN partida_personalizada pp ON s.idPartidaPersonalizada = pp.idPartidaPersonalizada
                         INNER JOIN usuario u ON u.idUsuario = hp.idJugador
                         WHERE hp.Estado = 'TERMINADA'
                           AND hp.idPartida = (SELECT h.idPartida FROM historial_partida h
                                               WHERE h.idSala = s.idSala AND h.Estado = 'TERMINADA'
                                               ORDER BY h.Puntuacion DESC, h.Fallos ASC, h.TiempoRestante DESC, h.idPartida ASC
                                               LIMIT 1)
                           AND s.idSala IN (SELECT j.idSala FROM historial_partida j WHERE j.idJugador = ?)
                         ORDER BY pp.nombre ASC, s.codigo ASC";
            return $this->consultar($consulta, "i", [$idJugador]);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    //resultados del jugador en cada sala en la que ha jugado, con su puesto entre los que la terminaron
    public function listarResultadosPorSala($idJugador)
    {
        try {
            $consulta = "SELECT pp.nombre AS nombrePartida, s.idSala, s.codigo,
                                hp.Puntuacion, hp.TiempoRestante, hp.Fallos, hp.Estado, hp.FechaHora,
                                (SELECT COUNT(*) FROM historial_partida h WHERE h.idSala = s.idSala AND h.Estado = 'TERMINADA') AS totalTerminadas,
                                (SELECT COUNT(*) FROM historial_partida h
                                 WHERE h.idSala = s.idSala AND h.Estado = 'TERMINADA'
                                   AND (h.Puntuacion > hp.Puntuacion OR (h.Puntuacion = hp.Puntuacion AND h.idPartida < hp.idPartida))) + 1 AS puesto
                         FROM historial_partida hp
                         INNER JOIN salas s ON s.idSala = hp.idSala
                         INNER JOIN partida_personalizada pp ON s.idPartidaPersonalizada = pp.idPartidaPersonalizada
                         WHERE hp.idJugador = ?
                         ORDER BY hp.idPartida DESC";
            return $this->consultar($consulta, "i", [$idJugador]);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    //por cada partida en la que el jugador ha jugado: cuantas salas se han lanzado y como han ido
    public function listarPartidasPorSalas($idJugador)
    {
        try {
            $consulta = "SELECT pp.nombre AS nombrePartida,
                                COUNT(DISTINCT s.idSala) AS salas,
                                COUNT(hp.idPartida) AS jugadores,
                                SUM(hp.Estado = 'TERMINADA') AS terminadas,
                                ROUND(AVG(CASE WHEN hp.Estado = 'TERMINADA' THEN hp.Puntuacion END)) AS mediaPuntos,
                                MAX(CASE WHEN hp.Estado = 'TERMINADA' THEN hp.Puntuacion END) AS mejorPuntos
                         FROM salas s
                         INNER JOIN partida_personalizada pp ON s.idPartidaPersonalizada = pp.idPartidaPersonalizada
                         INNER JOIN historial_partida hp ON hp.idSala = s.idSala
                         WHERE s.idSala IN (SELECT j.idSala FROM historial_partida j WHERE j.idJugador = ?)
                         GROUP BY pp.idPartidaPersonalizada, pp.nombre
                         ORDER BY pp.nombre ASC";
            return $this->consultar($consulta, "i", [$idJugador]);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }
}
