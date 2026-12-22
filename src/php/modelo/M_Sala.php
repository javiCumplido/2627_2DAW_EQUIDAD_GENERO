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

    private function generarCodigoUnico()
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $codigo = '';
            for ($i = 0; $i < 6; $i++) {
                $codigo .= $chars[random_int(0, strlen($chars) - 1)];
            }
        } while ($this->buscarSalaPorCodigo($codigo) !== false);

        return $codigo;
    }

    public function buscarSalaPorCodigo($codigo)
    {
        $this->error = "";
        try {
            $consulta = "SELECT s.idSala AS id_sala, s.codigo, s.nombre, s.descripcion,
                                s.fechaCreacion AS fecha_creacion,
                                s.idPartidaPersonalizada AS id_partida_personalizada,
                                pp.idAdmin AS id_admin, pp.idCategoria AS id_categoria, pp.idDificultad AS id_dificultad
                         FROM salas s
                         INNER JOIN partida_personalizada pp ON s.idPartidaPersonalizada = pp.idPartidaPersonalizada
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
        $this->error = "";
        try {
            $consulta = "SELECT s.idSala AS id_sala, s.codigo, s.nombre, s.descripcion,
                                s.fechaCreacion AS fecha_creacion,
                                s.idPartidaPersonalizada AS id_partida_personalizada,
                                pp.idAdmin AS id_admin, pp.idCategoria AS id_categoria, pp.idDificultad AS id_dificultad,
                                pp.nombre AS nombrePartida, c.Nombre AS categoria, d.Nombre AS dificultad, d.Tiempo AS tiempo
                         FROM salas s
                         INNER JOIN partida_personalizada pp ON s.idPartidaPersonalizada = pp.idPartidaPersonalizada
                         LEFT JOIN categoria c ON pp.idCategoria = c.idCategoria
                         LEFT JOIN dificultad d ON pp.idDificultad = d.idDificultad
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

    public function crearSala($idPartida, $idAdmin, $esSuperAdmin = false)
    {
        $this->error = "";
        try {
            $sqlCheck = "SELECT idPartidaPersonalizada, nombre, descripcion
                         FROM partida_personalizada
                         WHERE idPartidaPersonalizada = ?" . ($esSuperAdmin ? "" : " AND idAdmin = ?");
            $stmtCheck = $this->conexion->prepare($sqlCheck);
            if ($esSuperAdmin) {
                $stmtCheck->bind_param("i", $idPartida);
            } else {
                $stmtCheck->bind_param("ii", $idPartida, $idAdmin);
            }
            $stmtCheck->execute();
            $partida = $stmtCheck->get_result()->fetch_assoc();
            $stmtCheck->close();

            if (!$partida) {
                $this->error = "La partida no existe o no pertenece a este administrador";
                return false;
            }

            $codigo = $this->generarCodigoUnico();
            $nombreSala = $partida['nombre'];
            $descripcionSala = $partida['descripcion'] ?? 'Sala personalizada';

            $stmtSala = $this->conexion->prepare(
                "INSERT INTO salas (codigo, nombre, descripcion, fechaCreacion, idPartidaPersonalizada)
                 VALUES (?, ?, ?, NOW(), ?)"
            );
            $stmtSala->bind_param("sssi", $codigo, $nombreSala, $descripcionSala, $idPartida);
            $stmtSala->execute();
            $idSala = $this->conexion->insert_id;
            $stmtSala->close();

            return $idSala;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarCartasSala($idSala)
    {
        $this->error = "";
        try {
            $consulta = "SELECT c.idCarta AS id_carta, c.Nombre AS nombre, c.Mensaje AS mensaje, c.Foto AS foto,
                                co.idCartaOpuesta AS id_carta_opuesta,
                                co.Nombre AS nombreOpuesta, co.Mensaje AS mensajeOpuesta, co.Foto AS fotoOpuesta
                         FROM salas s
                         INNER JOIN cartas_partida cp ON s.idPartidaPersonalizada = cp.idPartidaPersonalizada
                         INNER JOIN cartas c ON cp.idCarta = c.idCarta
                         INNER JOIN cartas_opuestas co ON c.idCarta = co.idCarta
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

    public function listarSalasPorAdmin($idAdmin, $idPartida = 0, $esSuperAdmin = false)
    {
        $this->error = "";
        try {
            $sql = "SELECT s.idSala AS id_sala, s.codigo, s.nombre, s.descripcion,
                           s.fechaCreacion AS fecha_creacion,
                           s.idPartidaPersonalizada AS id_partida_personalizada,
                           pp.idCategoria AS id_categoria, pp.idDificultad AS id_dificultad,
                           c.Nombre AS categoria, d.Nombre AS dificultad,
                           (SELECT COUNT(DISTINCT hp.idJugador) FROM historial_partida hp WHERE hp.idSala = s.idSala) AS totalJugadores,
                           (SELECT COUNT(*) FROM historial_partida hp WHERE hp.idSala = s.idSala AND hp.estado = 'TERMINADA') AS totalTerminadas
                    FROM salas s
                    INNER JOIN partida_personalizada pp ON s.idPartidaPersonalizada = pp.idPartidaPersonalizada
                    LEFT JOIN categoria c ON pp.idCategoria = c.idCategoria
                    LEFT JOIN dificultad d ON pp.idDificultad = d.idDificultad
                    WHERE 1=1";

            $params = [];
            $types = "";
            if (!$esSuperAdmin) {
                $sql .= " AND pp.idAdmin = ?";
                $params[] = $idAdmin;
                $types .= "i";
            }
            if ($idPartida > 0) {
                $sql .= " AND pp.idPartidaPersonalizada = ?";
                $params[] = $idPartida;
                $types .= "i";
            }
            $sql .= " ORDER BY s.idSala DESC";

            $stmt = $this->conexion->prepare($sql);
            if ($types !== "") {
                $stmt->bind_param($types, ...$params);
            }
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

    public function borrarSala($idSala, $idAdmin, $esSuperAdmin = false)
    {
        $this->error = "";
        try {
            $consulta = "DELETE s FROM salas s
                         INNER JOIN partida_personalizada pp ON s.idPartidaPersonalizada = pp.idPartidaPersonalizada
                         WHERE s.idSala = ?" . ($esSuperAdmin ? "" : " AND pp.idAdmin = ?");
            $stmt = $this->conexion->prepare($consulta);
            if ($esSuperAdmin) {
                $stmt->bind_param("i", $idSala);
            } else {
                $stmt->bind_param("ii", $idSala, $idAdmin);
            }
            $resultado = $stmt->execute();
            $stmt->close();

            return (bool) $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function registrarJugadorEnSala($idJugador, $idSala)
    {
        $this->error = "";
        try {
            $stmtBusca = $this->conexion->prepare(
                "SELECT idPartida, estado FROM historial_partida WHERE idJugador = ? AND idSala = ? LIMIT 1"
            );
            $stmtBusca->bind_param("ii", $idJugador, $idSala);
            $stmtBusca->execute();
            $existente = $stmtBusca->get_result()->fetch_assoc();
            $stmtBusca->close();

            if ($existente) {
                return [
                    'idPartida' => (int) $existente['idPartida'],
                    'estado' => $existente['estado'],
                ];
            }

            return $this->abrirPartidaEnSala($idJugador, $idSala);
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    // abre una partida nueva (JUGANDO) de un jugador en una sala y devuelve su id
    public function abrirPartidaEnSala($idJugador, $idSala)
    {
        $this->error = "";
        try {
            // la partida queda a medias (JUGANDO) hasta que el jugador la termine; se guarda con la
            // categoria, la dificultad y el tiempo de la partida personalizada a la que pertenece la sala
            $stmtIns = $this->conexion->prepare(
                "INSERT INTO historial_partida (idJugador, idSala, Puntuacion, Vidas, TiempoTotal, TiempoRestante, Fallos, Estado, FechaHora, idCategoria, idDificultad)
                 SELECT ?, s.idSala, 0, 0, d.Tiempo, 0, 0, 'JUGANDO', NOW(), pp.idCategoria, pp.idDificultad
                 FROM salas s
                 INNER JOIN partida_personalizada pp ON pp.idPartidaPersonalizada = s.idPartidaPersonalizada
                 INNER JOIN dificultad d ON d.idDificultad = pp.idDificultad
                 WHERE s.idSala = ?"
            );
            $stmtIns->bind_param("ii", $idJugador, $idSala);
            $stmtIns->execute();
            $idPartida = $this->conexion->insert_id;
            $stmtIns->close();

            return [
                'idPartida' => (int) $idPartida,
                'estado' => 'JUGANDO',
            ];
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function tieneHistorialPendiente($idJugador, $idSala)
    {
        $this->error = "";
        try {
            $stmt = $this->conexion->prepare(
                "SELECT idPartida FROM historial_partida WHERE idJugador = ? AND idSala = ? AND estado = 'JUGANDO' LIMIT 1"
            );
            $stmt->bind_param("ii", $idJugador, $idSala);
            $stmt->execute();
            $fila = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            return (bool) $fila;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function obtenerDificultadDeHistorial($idPartidaHistorial, $idJugador)
    {
        $this->error = "";
        try {
            $stmt = $this->conexion->prepare(
                "SELECT d.idDificultad AS id_dificultad, d.Nombre AS nombre, d.Cuadricula AS cuadricula, d.Tiempo AS tiempo
                 FROM historial_partida hp
                 INNER JOIN salas s ON hp.idSala = s.idSala
                 INNER JOIN partida_personalizada pp ON s.idPartidaPersonalizada = pp.idPartidaPersonalizada
                 INNER JOIN dificultad d ON pp.idDificultad = d.idDificultad
                 WHERE hp.idPartida = ? AND hp.idJugador = ? LIMIT 1"
            );
            $stmt->bind_param("ii", $idPartidaHistorial, $idJugador);
            $stmt->execute();
            $fila = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            return $fila ?: false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function terminarPartida($idPartidaHistorial, $idJugador, $puntos, $tiempoRestante, $fallos)
    {
        $this->error = "";
        try {
            $stmt = $this->conexion->prepare(
                "UPDATE historial_partida
                 SET puntuacion = ?, tiempoRestante = ?, fallos = ?, estado = 'TERMINADA', fechaHora = NOW()
                 WHERE idPartida = ? AND idJugador = ? AND Estado IN ('JUGANDO', 'PAUSADA')"
            );
            $stmt->bind_param("iiiii", $puntos, $tiempoRestante, $fallos, $idPartidaHistorial, $idJugador);
            $resultado = $stmt->execute();
            $stmt->close();

            return (bool) $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    public function listarHistorialSala($idSala)
    {
        $this->error = "";
        try {
            $stmt = $this->conexion->prepare(
                "SELECT hp.idPartida AS id_partida, hp.idJugador AS id_jugador, u.Nickname AS nickname,
                        hp.puntuacion, hp.tiempoRestante AS tiempo_restante, hp.fallos, hp.estado, hp.fechaHora AS fecha_hora
                 FROM historial_partida hp
                 INNER JOIN usuario u ON hp.idJugador = u.idUsuario
                 WHERE hp.idSala = ?
                 ORDER BY hp.puntuacion DESC, hp.tiempoRestante DESC, hp.fallos ASC"
            );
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

    public function listarResultadosPorSala($idJugador)
    {
        $this->error = "";
        try {
            $stmt = $this->conexion->prepare(
                "SELECT hp.idSala AS id_sala, hp.estado, hp.puntuacion,
                        (SELECT COUNT(*) + 1
                         FROM historial_partida hp2
                         WHERE hp2.idSala = hp.idSala
                           AND hp2.estado = 'TERMINADA'
                           AND (hp2.puntuacion > hp.puntuacion
                                OR (hp2.puntuacion = hp.puntuacion AND hp2.tiempoRestante > hp.tiempoRestante))) AS puesto
                 FROM historial_partida hp
                 WHERE hp.idJugador = ?"
            );
            $stmt->bind_param("i", $idJugador);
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

    // devuelve en un array el resultado de una consulta preparada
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

    // salas en las que ha jugado un jugador, con su partida y cuantas partidas se han terminado en cada una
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

    // ranking de una sala: solo partidas terminadas, ordenadas por puntos, menos fallos y mas tiempo restante
    public function listarRankingSala($idSala)
    {
        try {
            $consulta = "SELECT hp.idJugador AS id_jugador, hp.Puntuacion AS puntuacion, hp.TiempoRestante AS tiempo_restante, hp.Fallos AS fallos, hp.FechaHora AS fecha_hora,
                                u.Nickname AS nickname, u.foto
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

    // el mejor resultado de cada sala (una fila por sala); con un jugador, solo de las salas en las que ha jugado
    public function listarMejoresPorSala($idJugador)
    {
        try {
            $consulta = "SELECT pp.nombre AS nombrePartida, pp.idAdmin AS id_admin, s.idSala AS id_sala, s.codigo,
                                u.Nickname AS mejorJugador, u.foto AS fotoMejor, hp.Puntuacion AS puntuacion, hp.TiempoRestante AS tiempo_restante, hp.Fallos AS fallos, hp.FechaHora AS fecha_hora,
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

    // id del registro del historial que un jugador tiene a medias en una sala, o false si no tiene ninguno
    public function buscarHistorialPendiente($idJugador, $idSala)
    {
        $this->error = "";
        try {
            $filas = $this->consultar(
                "SELECT idPartida FROM historial_partida WHERE idJugador = ? AND idSala = ? AND Estado IN ('JUGANDO', 'PAUSADA') ORDER BY idPartida DESC LIMIT 1",
                "ii",
                [$idJugador, $idSala]
            );

            return $filas ? (int) $filas[0]['idPartida'] : false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    // guarda una partida terminada en el historial (con su sala o con NULL si se jugo suelta) y devuelve su id
    public function crearHistorialSuelto($idJugador, $idCategoria, $idDificultad, $tiempoTotal, $puntuacion, $tiempoRestante, $fallos, $idSala = null)
    {
        $this->error = "";
        try {
            $stmt = $this->conexion->prepare(
                "INSERT INTO historial_partida (FechaHora, Puntuacion, Vidas, TiempoTotal, TiempoRestante, Fallos, Estado, idJugador, idCategoria, idDificultad, idSala)
                 VALUES (NOW(), ?, 0, ?, ?, ?, 'TERMINADA', ?, ?, ?, ?)"
            );
            $stmt->bind_param("iiiiiiii", $puntuacion, $tiempoTotal, $tiempoRestante, $fallos, $idJugador, $idCategoria, $idDificultad, $idSala);
            $stmt->execute();
            $id = $this->conexion->insert_id;
            $stmt->close();

            return $id;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }
}