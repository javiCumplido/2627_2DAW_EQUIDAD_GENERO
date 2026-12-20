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

    public function crearSala($idPartida, $idAdmin, $esSuperAdmin = false)
    {
        $this->partidas ??= new M_PartidasPersonalizadas();
        $partida = $this->partidas->obtenerPartidaDeAdmin($idPartida, $idAdmin, $esSuperAdmin);
        if (!$partida) {
            $this->error = "La partida no existe o no pertenece a este administrador";
            return false;
        }

        $descripcion = $partida['descripcion'] ?: 'sin descripcion';

        for ($intento = 0; $intento < 5; $intento++) {
            $codigo = strtoupper(substr(md5(uniqid((string) rand(), true)), 0, 6));
            try {
                $stmt = $this->conexion->prepare(
                    "INSERT INTO salas (codigo, nombre, descripcion, fechaCreacion, idPartidaPersonalizada)
                     VALUES (?, ?, ?, NOW(), ?)"
                );
                $stmt->bind_param("sssi", $codigo, $partida['nombre'], $descripcion, $idPartida);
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
            $consulta = "SELECT s.*, s.idSala AS id_sala, s.idPartidaPersonalizada AS id_partida_personalizada,
                                pp.idAdmin AS id_admin, pp.nombre AS nombrePartida, pp.idCategoria AS id_categoria, pp.idDificultad AS id_dificultad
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
            $consulta = "SELECT s.*, s.idSala AS id_sala, s.idPartidaPersonalizada AS id_partida_personalizada,
                                pp.idAdmin AS id_admin, pp.nombre AS nombrePartida, pp.idCategoria AS id_categoria, pp.idDificultad AS id_dificultad,
                                c.Nombre AS categoria, d.Nombre AS dificultad, d.Tiempo AS tiempo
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

    public function listarCartasSala($idSala)
    {
        try {
            $consulta = "SELECT c.idCarta AS id_carta, c.Nombre AS nombre, c.Mensaje AS mensaje, c.Foto AS foto,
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

    public function listarSalasPorAdmin($idAdmin, $idPartida = 0, $esSuperAdmin = false)
    {
        try {
            $consulta = "SELECT s.*, s.idSala AS id_sala, pp.nombre AS nombrePartida, pp.idAdmin AS id_admin, u.Nickname AS nombreAdmin,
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

    public function registrarJugadorEnSala($idJugador, $idSala)
    {
        try {
            $filas = $this->consultar(
                "SELECT idPartida AS id_partida, Estado AS estado FROM historial_partida WHERE idJugador = ? AND idSala = ?",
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
            $idCategoria = (int) $sala['id_categoria'];
            $idDificultad = (int) $sala['id_dificultad'];

            $stmt = $this->conexion->prepare(
                "INSERT INTO historial_partida (FechaHora, Puntuacion, Vidas, TiempoTotal, TiempoRestante, Fallos, Estado, idJugador, idCategoria, idDificultad, idSala)
                 VALUES (NOW(), 0, 0, ?, ?, 0, 'PAUSADA', ?, ?, ?, ?)"
            );
            $stmt->bind_param("iiiiii", $tiempoTotal, $tiempoTotal, $idJugador, $idCategoria, $idDificultad, $idSala);
            $stmt->execute();
            $idPartida = $this->conexion->insert_id;
            $stmt->close();

            return ['idPartida' => (int) $idPartida, 'estado' => 'PAUSADA'];
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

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

    public function obtenerDificultadDeHistorial($idPartida, $idJugador)
    {
        try {
            $filas = $this->consultar(
                "SELECT d.Cuadricula AS cuadricula, d.Tiempo AS tiempo
                 FROM historial_partida h
                 JOIN dificultad d ON d.idDificultad = h.idDificultad
                 WHERE h.idPartida = ? AND h.idJugador = ?",
                "ii",
                [$idPartida, $idJugador]
            );
            return $filas ? $filas[0] : false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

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

    public function listarHistorialSala($idSala)
    {
        try {
            $consulta = "SELECT hp.*, hp.idPartida AS id_partida, hp.Estado AS estado, hp.Puntuacion AS puntuacion,
                                hp.TiempoRestante AS tiempo_restante, hp.Fallos AS fallos, hp.FechaHora AS fecha_hora,
                                u.Nickname AS nickname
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

    public function listarRankingSala($idSala)
    {
        try {
            $consulta = "SELECT hp.idJugador AS id_jugador, hp.Puntuacion AS puntuacion, hp.TiempoRestante AS tiempo_restante,
                                hp.Fallos AS fallos, hp.FechaHora AS fecha_hora, u.Nickname AS nickname, u.foto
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

    public function listarSalasDeJugador($idJugador)
    {
        try {
            $consulta = "SELECT s.*, s.idSala AS id_sala, pp.nombre AS nombrePartida,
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

    public function listarMejoresPorSala($idJugador)
    {
        try {
            $consulta = "SELECT pp.nombre AS nombrePartida, pp.idAdmin AS id_admin, s.idSala AS id_sala, s.codigo,
                                u.Nickname AS mejorJugador, u.foto AS fotoMejor, hp.Puntuacion AS puntuacion,
                                hp.TiempoRestante AS tiempo_restante, hp.Fallos AS fallos, hp.FechaHora AS fecha_hora,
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
                           " . ($idJugador > 0 ? "AND s.idSala IN (SELECT j.idSala FROM historial_partida j WHERE j.idJugador = ?)" : "") . "
                         ORDER BY pp.nombre ASC, s.codigo ASC";
            return $this->consultar($consulta, $idJugador > 0 ? "i" : "", $idJugador > 0 ? [$idJugador] : []);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarResultadosPorSala($idJugador)
    {
        try {
            $consulta = "SELECT pp.nombre AS nombrePartida, s.idSala AS id_sala, s.codigo,
                                hp.Puntuacion AS puntuacion, hp.TiempoRestante AS tiempo_restante, hp.Fallos AS fallos,
                                hp.Estado AS estado, hp.FechaHora AS fecha_hora,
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
}