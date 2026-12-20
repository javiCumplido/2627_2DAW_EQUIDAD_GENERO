<?php

require_once __DIR__ . "/../config/configdb.php";
require_once __DIR__ . "/M_PartidasPersonalizadas.php";

class M_Sala extends Conexion
{
    public $error = "";
    private $partidas;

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

    // ---------------- Salas ----------------
    // crea una sala nueva para una partida del admin con un codigo unico de 6 caracteres y devuelve su id.
    // $idPartida (int)
    // $idAdmin (int)
    // $esSuperAdmin (bool)
    // Devuelve int|false
    public function crearSala($idPartida, $idAdmin, $esSuperAdmin = false)
    {
        // la partida pertenece al modelo de partidas personalizadas
        $this->partidas ??= new M_PartidasPersonalizadas();
        $partida = $this->partidas->obtenerPartidaDeAdmin($idPartida, $idAdmin, $esSuperAdmin);
        if (!$partida) {
            $this->error = "La partida no existe o no pertenece a este administrador";
            return false;
        }

        for ($intento = 0; $intento < 5; $intento++) {
            $codigo = strtoupper(substr(md5(uniqid((string) rand(), true)), 0, 6));
            try {
                $stmt = $this->conexion->prepare(
                    "INSERT INTO Sala (codigo, nombre, descripcion, fecha_creacion, id_partida_personalizada)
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

    // Devuelve la sala que tiene un codigo, con los datos de su partida.
    // $codigo (string)
    // Devuelve array|false
    public function buscarSalaPorCodigo($codigo)
    {
        try {
            $consulta = "SELECT s.*, s.id AS id_sala, pp.id_admin, pp.nombre AS nombrePartida, pp.id_categoria, pp.id_dificultad
                         FROM Sala s
                         INNER JOIN PartidaPersonalizada pp ON s.id_partida_personalizada = pp.id
                         WHERE s.codigo = ?";
            $filas = $this->consultar($consulta, "s", [$codigo]);
            return $filas[0] ?? false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    // Devuelve una sala por su id con los datos de su partida, categoria y dificultad.
    // $idSala (int)
    // Devuelve array|false
    public function obtenerSalaPorId($idSala)
    {
        try {
            $consulta = "SELECT s.*, s.id AS id_sala, pp.id_admin, pp.nombre AS nombrePartida, pp.id_categoria, pp.id_dificultad,
                                c.nombre AS categoria, d.nombre AS dificultad, d.tiempo
                         FROM Sala s
                         INNER JOIN PartidaPersonalizada pp ON s.id_partida_personalizada = pp.id
                         LEFT JOIN Categoria c ON pp.id_categoria = c.id
                         LEFT JOIN Dificultad d ON pp.id_dificultad = d.id
                         WHERE s.id = ?";
            $filas = $this->consultar($consulta, "i", [$idSala]);
            return $filas[0] ?? false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }
    // las cartas de la partida a la que pertenece la sala, con su carta opuesta.
    // $idSala (int)
    // Devuelve array|false
    public function listarCartasSala($idSala)
    {
        try {
            $consulta = "SELECT c.id AS id_carta, c.nombre, c.mensaje, c.foto,
                                co.nombre AS nombreOpuesta, co.mensaje AS mensajeOpuesta, co.foto AS fotoOpuesta
                         FROM Sala s
                         INNER JOIN CartaPartida cp ON s.id_partida_personalizada = cp.id_partida_personalizada
                         INNER JOIN Carta c ON cp.id_carta = c.id
                         INNER JOIN CartaOpuesta co ON c.id = co.id_carta
                         WHERE s.id = ?";
            return $this->consultar($consulta, "i", [$idSala]);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }
    // salas de las partidas de un admin con su partida y cuantos jugadores las han jugado; con idPartida > 0 solo las de esa partida.
    // $idAdmin (int)
    // $idPartida (int)
    // $esSuperAdmin (bool)
    // Devuelve array|false
    public function listarSalasPorAdmin($idAdmin, $idPartida = 0, $esSuperAdmin = false)
    {
        try {
            $consulta = "SELECT s.*, s.id AS id_sala, pp.nombre AS nombrePartida, pp.id_admin, u.nickname AS nombreAdmin,
                                c.nombre AS categoria, d.nombre AS dificultad,
                                (SELECT COUNT(*) FROM HistorialPartida hp WHERE hp.id_sala = s.id) AS totalJugadores,
                                (SELECT COUNT(*) FROM HistorialPartida hp WHERE hp.id_sala = s.id AND hp.estado = 'TERMINADA') AS totalTerminadas
                         FROM Sala s
                         INNER JOIN PartidaPersonalizada pp ON s.id_partida_personalizada = pp.id
                         LEFT JOIN Categoria c ON pp.id_categoria = c.id
                         LEFT JOIN Dificultad d ON pp.id_dificultad = d.id
                         LEFT JOIN Usuario u ON u.id = pp.id_admin
                         WHERE " . ($esSuperAdmin ? "1 = 1" : "pp.id_admin = ?") . ($idPartida > 0 ? " AND pp.id = ?" : "") . "
                         ORDER BY s.id DESC";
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
    // borra una sala solo si su partida pertenece al admin (el superadmin puede borrar cualquiera).
    // $idSala (int)
    // $idAdmin (int)
    // $esSuperAdmin (bool)
    // Devuelve bool
    public function borrarSala($idSala, $idAdmin, $esSuperAdmin = false)
    {
        try {
            $sql = "DELETE s FROM Sala s
                 INNER JOIN PartidaPersonalizada pp ON s.id_partida_personalizada = pp.id
                 WHERE s.id = ?" . ($esSuperAdmin ? "" : " AND pp.id_admin = ?");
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
    // devuelve ['idPartida' => id de la fila de historial, 'estado' => estado]; si ya la termino, no se vuelve a crear.
    // $idJugador (int)
    // $idSala (int)
    // Devuelve array|false
    public function registrarJugadorEnSala($idJugador, $idSala)
    {
        try {
            $filas = $this->consultar(
                "SELECT id AS id_partida, estado FROM HistorialPartida WHERE id_jugador = ? AND id_sala = ?",
                "ii",
                [$idJugador, $idSala]
            );
            if (isset($filas[0])) {
                return ['idPartida' => (int) $filas[0]['id_partida'], 'estado' => $filas[0]['estado']];
            }

            $sala = $this->obtenerSalaPorId($idSala);
            if (!$sala) {
                $this->error = "La sala no existe";
                return false;
            }

            $tiempoTotal = (int) $sala['tiempo'];
            $stmt = $this->conexion->prepare(
                "INSERT INTO HistorialPartida (fecha_hora, puntuacion, vidas, tiempo_total, tiempo_restante, fallos, estado, id_jugador, id_categoria, id_dificultad, id_sala)
                 VALUES (NOW(), 0, 0, ?, ?, 0, 'PAUSADA', ?, ?, ?, ?)"
            );
            $stmt->bind_param("iiiiii", $tiempoTotal, $tiempoTotal, $idJugador, $sala['id_categoria'], $sala['id_dificultad'], $idSala);
            $stmt->execute();
            $idPartida = $this->conexion->insert_id;
            $stmt->close();

            return ['idPartida' => (int) $idPartida, 'estado' => 'PAUSADA'];
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }
    // dice si un jugador tiene una partida de la sala pendiente de terminar (PAUSADA), para dejarle cargar su tablero.
    // $idJugador (int)
    // $idSala (int)
    // Devuelve bool
    public function tieneHistorialPendiente($idJugador, $idSala)
    {
        try {
            $consulta = "SELECT id FROM HistorialPartida WHERE id_jugador = ? AND id_sala = ? AND estado = 'PAUSADA'";
            return count($this->consultar($consulta, "ii", [$idJugador, $idSala])) > 0;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }
    // marca como TERMINADA la partida del historial de un jugador en una sala con sus puntos, tiempo restante y fallos.
    // $idPartida (int)
    // $idJugador (int)
    // $puntos (int)
    // $tiempoRestante (int)
    // $fallos (int)
    // Devuelve bool
    public function terminarPartida($idPartida, $idJugador, $puntos, $tiempoRestante, $fallos)
    {
        try {
            $stmt = $this->conexion->prepare(
                "UPDATE HistorialPartida
                 SET puntuacion = ?, tiempo_restante = ?, fallos = ?, estado = 'TERMINADA', fecha_hora = NOW()
                 WHERE id = ? AND id_jugador = ? AND estado = 'PAUSADA'"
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
    // el historial de una sala: cada jugador con su nickname, estado y resultados.
    // $idSala (int)
    // Devuelve array|false
    public function listarHistorialSala($idSala)
    {
        try {
            $consulta = "SELECT hp.*, hp.id AS id_partida, u.nickname
                         FROM HistorialPartida hp
                         INNER JOIN Usuario u ON hp.id_jugador = u.id
                         WHERE hp.id_sala = ?
                         ORDER BY hp.estado ASC, hp.puntuacion DESC, hp.id ASC";
            return $this->consultar($consulta, "i", [$idSala]);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    // ---------------- Estadisticas de grupos ----------------
    // ranking de una sala: solo partidas terminadas, ordenadas por puntos, menos fallos y mas tiempo restante.
    // $idSala (int)
    // Devuelve array|false
    public function listarRankingSala($idSala)
    {
        try {
            $consulta = "SELECT hp.id_jugador, hp.puntuacion, hp.tiempo_restante, hp.fallos, hp.fecha_hora, u.nickname, u.foto
                         FROM HistorialPartida hp
                         INNER JOIN Usuario u ON hp.id_jugador = u.id
                         WHERE hp.id_sala = ? AND hp.estado = 'TERMINADA'
                         ORDER BY hp.puntuacion DESC, hp.fallos ASC, hp.tiempo_restante DESC, hp.fecha_hora ASC";
            return $this->consultar($consulta, "i", [$idSala]);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }
    // las salas en las que un jugador tiene partida en el historial, con su partida y cuantos jugadores la terminaron.
    // $idJugador (int)
    // Devuelve array|false
    public function listarSalasDeJugador($idJugador)
    {
        try {
            $consulta = "SELECT s.*, s.id AS id_sala, pp.nombre AS nombrePartida,
                                c.nombre AS categoria, d.nombre AS dificultad,
                                (SELECT COUNT(*) FROM HistorialPartida h WHERE h.id_sala = s.id AND h.estado = 'TERMINADA') AS totalTerminadas
                         FROM HistorialPartida hp
                         INNER JOIN Sala s ON s.id = hp.id_sala
                         INNER JOIN PartidaPersonalizada pp ON s.id_partida_personalizada = pp.id
                         LEFT JOIN Categoria c ON pp.id_categoria = c.id
                         LEFT JOIN Dificultad d ON pp.id_dificultad = d.id
                         WHERE hp.id_jugador = ?
                         GROUP BY s.id
                         ORDER BY MAX(hp.id) DESC";
            return $this->consultar($consulta, "i", [$idJugador]);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }
    // el mejor resultado de cada sala en la que ha jugado el jugador (una fila por sala), con su partida y cuantos la terminaron.
    // $idJugador (int)
    // Devuelve array|false
    public function listarMejoresPorSala($idJugador)
    {
        try {
            $consulta = "SELECT pp.nombre AS nombrePartida, pp.id_admin, s.id AS id_sala, s.codigo,
                                u.nickname AS mejorJugador, u.foto AS fotoMejor, hp.puntuacion, hp.tiempo_restante, hp.fallos, hp.fecha_hora,
                                (SELECT COUNT(*) FROM HistorialPartida h WHERE h.id_sala = s.id AND h.estado = 'TERMINADA') AS totalTerminadas
                         FROM HistorialPartida hp
                         INNER JOIN Sala s ON s.id = hp.id_sala
                         INNER JOIN PartidaPersonalizada pp ON s.id_partida_personalizada = pp.id
                         INNER JOIN Usuario u ON u.id = hp.id_jugador
                         WHERE hp.estado = 'TERMINADA'
                           AND hp.id = (SELECT h.id FROM HistorialPartida h
                                               WHERE h.id_sala = s.id AND h.estado = 'TERMINADA'
                                               ORDER BY h.puntuacion DESC, h.fallos ASC, h.tiempo_restante DESC, h.id ASC
                                               LIMIT 1)
                           " . ($idJugador > 0 ? "AND s.id IN (SELECT j.id_sala FROM HistorialPartida j WHERE j.id_jugador = ?)" : "") . "
                         ORDER BY pp.nombre ASC, s.codigo ASC";
            return $this->consultar($consulta, $idJugador > 0 ? "i" : "", $idJugador > 0 ? [$idJugador] : []);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }
    // resultados del jugador en cada sala en la que ha jugado, con su puesto entre los que la terminaron.
    // $idJugador (int)
    // Devuelve array|false
    public function listarResultadosPorSala($idJugador)
    {
        try {
            $consulta = "SELECT pp.nombre AS nombrePartida, s.id AS id_sala, s.codigo,
                                hp.puntuacion, hp.tiempo_restante, hp.fallos, hp.estado, hp.fecha_hora,
                                (SELECT COUNT(*) FROM HistorialPartida h WHERE h.id_sala = s.id AND h.estado = 'TERMINADA') AS totalTerminadas,
                                (SELECT COUNT(*) FROM HistorialPartida h
                                 WHERE h.id_sala = s.id AND h.estado = 'TERMINADA'
                                   AND (h.puntuacion > hp.puntuacion OR (h.puntuacion = hp.puntuacion AND h.id < hp.id))) + 1 AS puesto
                         FROM HistorialPartida hp
                         INNER JOIN Sala s ON s.id = hp.id_sala
                         INNER JOIN PartidaPersonalizada pp ON s.id_partida_personalizada = pp.id
                         WHERE hp.id_jugador = ?
                         ORDER BY hp.id DESC";
            return $this->consultar($consulta, "i", [$idJugador]);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

}
