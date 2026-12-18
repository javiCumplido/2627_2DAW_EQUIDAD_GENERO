<?php

require_once __DIR__ . "/../config/configdb.php";

class M_Sala extends Conexion
{
    public $error = "";

    //guarda en la propiedad error un mensaje legible segun el codigo de mysql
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

    //obtiene todas las dificultades registradas en la base de datos
    function listarDificultades()
    {
        try {
            $consulta = "SELECT * FROM dificultad";
            $resultado = $this->conexion->query($consulta);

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

    //obtiene todas las categorias registradas en la base de datos
    function listarCategorias()
    {
        try {
            $consulta = "SELECT * FROM categorias";
            $resultado = $this->conexion->query($consulta);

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

    //devuelve todas las cartas que pertenecen a una categoria concreta
    function listarCartasPorCategoria($idCategoria)
    {
        try {
            $consulta = "SELECT * FROM cartas WHERE idCategoria = ?";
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
            return false;
        }
    }

    //crea la sala y guarda sus cartas seleccionadas usando una transaccion
    function guardarSala($codigo, $idAdmin, $idDificultad, $idCategoria, $cartasSeleccionadas)
    {
        try {
            $this->conexion->begin_transaction();

            $consultaSala = "INSERT INTO sala (codigo, idAdmin, idDificultad, idCategoria, estado) VALUES (?, ?, ?, ?, 'ESPERANDO')";
            $stmtSala = $this->conexion->prepare($consultaSala);
            $stmtSala->bind_param("siii", $codigo, $idAdmin, $idDificultad, $idCategoria);

            if ($stmtSala->execute()) {
                $idSala = $this->conexion->insert_id;
                $stmtSala->close();

                $consultaCarta = "INSERT INTO sala_carta (idSala, idCarta) VALUES (?, ?)";
                $stmtCarta = $this->conexion->prepare($consultaCarta);

                foreach ($cartasSeleccionadas as $idCarta) {
                    $idCartaInt = (int)$idCarta;
                    $stmtCarta->bind_param("ii", $idSala, $idCartaInt);
                    $stmtCarta->execute();
                }

                $stmtCarta->close();
                $this->conexion->commit();
                return $idSala;
            }

            $this->conexion->rollback();
            return false;
        } catch (mysqli_sql_exception $e) {
            $this->conexion->rollback();
            $this->manejarError($e);
            return false;
        }
    }

    //busca una sala por su codigo siempre que siga en estado ESPERANDO
    function buscarSalaPorCodigo($codigo)
    {
        try {
            $consulta = "SELECT * FROM sala WHERE codigo = ? AND estado = 'ESPERANDO'";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("s", $codigo);
            $stmt->execute();

            $resultado = $stmt->get_result();
            $sala = $resultado->fetch_assoc();
            $stmt->close();
            return $sala ? $sala : false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    //busca y devuelve los datos de una sala a partir de su id
    function obtenerSalaPorId($idSala)
    {
        try {
            $consulta = "SELECT * FROM sala WHERE idSala = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idSala);
            $stmt->execute();

            $resultado = $stmt->get_result();
            $sala = $resultado->fetch_assoc();
            $stmt->close();

            return $sala ? $sala : false;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    //registra la union de un jugador con su nombre de grupo en una sala
    function unirJugadorSala($idJugador, $idSala, $nombreGrupo)
    {
        try {
            $consulta = "INSERT INTO jugador_sala (idJugador, idSala, nombreGrupo) VALUES (?, ?, ?)";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("iis", $idJugador, $idSala, $nombreGrupo);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    //obtiene los jugadores conectados en una sala junto con su grupo y nickname
    function listarJugadoresSala($idSala)
    {
        try {
            $consulta = "SELECT js.idJugador, js.nombreGrupo, u.nickname 
                         FROM jugador_sala js
                         INNER JOIN jugador j ON js.idJugador = j.idUsuario
                         INNER JOIN usuario u ON j.idUsuario = u.idUsuario
                         WHERE js.idSala = ?";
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

    //actualiza el estado de una sala (ESPERANDO, JUGANDO o FINALIZADA)
    function cambiarEstadoSala($idSala, $nuevoEstado)
    {
        try {
            $consulta = "UPDATE sala SET estado = ? WHERE idSala = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("si", $nuevoEstado, $idSala);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    //cambia el codigo de acceso de una sala existente
    function modificarCodigoSala($idSala, $nuevoCodigo)
    {
        try {
            $consulta = "UPDATE sala SET codigo = ? WHERE idSala = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("si", $nuevoCodigo, $idSala);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            $this->manejarError($e);
            return false;
        }
    }

    //obtiene las cartas asignadas a una sala junto con sus cartas opuestas
    function listarCartasSala($idSala)
    {
        try {
            $consulta = "SELECT c.*, co.idCartaOpuesta, co.nombre AS nombreOpuesta, co.mensaje AS mensajeOpuesta, co.foto AS fotoOpuesta 
                         FROM sala_carta sc 
                         INNER JOIN cartas c ON sc.idCarta = c.idCarta 
                         INNER JOIN cartasopuestas co ON c.idCarta = co.idCarta 
                         WHERE sc.idSala = ?";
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

    //lista las salas creadas por un administrador con su categoria, dificultad y numero de jugadores
    function listarSalasPorAdmin($idAdmin)
    {
        try {
            $consulta = "SELECT s.*, c.nombre AS categoria, d.nombre AS dificultad,
                                (SELECT COUNT(*) FROM jugador_sala js WHERE js.idSala = s.idSala) AS totalJugadores
                         FROM sala s
                         LEFT JOIN categorias c ON s.idCategoria = c.idCategoria
                         LEFT JOIN dificultad d ON s.idDificultad = d.idDificultad
                         WHERE s.idAdmin = ?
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

    //actualiza la dificultad y la categoria de una sala perteneciente al administrador
    function actualizarSala($idSala, $idAdmin, $idDificultad, $idCategoria)
    {
        try {
            $consulta = "UPDATE sala SET idDificultad = ?, idCategoria = ? WHERE idSala = ? AND idAdmin = ?";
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

    //elimina una sala concreta verificando que pertenezca al administrador
    function borrarSala($idSala, $idAdmin)
    {
        try {
            $consulta = "DELETE FROM sala WHERE idSala = ? AND idAdmin = ?";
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