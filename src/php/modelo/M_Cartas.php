<?php

    require __DIR__ . "/../config/configdb.php";

    class M_Cartas extends Conexion
    {
        //muestra un mensaje legible segun el codigo de error de mysql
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

        //inserta una categoria nueva en la base de datos
        public function guardarCategoria($categoria)
        {
            try {
                $consulta = "INSERT INTO categoria (Nombre) VALUES (?)";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("s", $categoria);
                $resultado = $stmt->execute();
                $stmt->close();

                return (bool) $resultado;
            } catch (mysqli_sql_exception $e) {
                $this->errores($e);
            }

            return false;
        }

        //devuelve todas las categorias ordenadas por id
        public function listarCategorias()
        {
            try {
                $consulta = "SELECT * FROM categoria ORDER BY idCategoria ASC";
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

        //busca y devuelve una categoria concreta por su id
        public function obtenerCategoria($idCategoria)
        {
            try {
                $consulta = "SELECT * FROM categoria WHERE idCategoria = ?";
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

        //actualiza el nombre de una categoria existente
        public function modificarCategoria($idCategoria, $categoria)
        {
            try {
                $consulta = "UPDATE categoria SET Nombre = ? WHERE idCategoria = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("si", $categoria, $idCategoria);
                $resultado = $stmt->execute();
                $stmt->close();

                return (bool) $resultado;
            } catch (mysqli_sql_exception $e) {
                $this->errores($e);
            }

            return false;
        }

        //elimina una categoria de la tabla usando su id
        public function borrarCategoria($idCategoria)
        {
            try {
                $consulta = "DELETE FROM categoria WHERE idCategoria = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("i", $idCategoria);
                $resultado = $stmt->execute();
                $stmt->close();

                return (bool) $resultado;
            } catch (mysqli_sql_exception $e) {
                $this->errores($e);
            }

            return false;
        }

        //inserta una carta normal nueva asociada a una categoria
        public function guardarCartas($idCategoria, $nombreCarta, $mensajeCarta, $fotoCarta)
        {
            try {
                $consulta = "INSERT INTO cartas (idCategoria, Nombre, Mensaje, Foto) VALUES (?, ?, ?, ?)";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("isss", $idCategoria, $nombreCarta, $mensajeCarta, $fotoCarta);
                $resultado = $stmt->execute();
                $stmt->close();

                return (bool) $resultado;
            } catch (mysqli_sql_exception $e) {
                $this->errores($e);
            }

            return false;
        }

        //devuelve todas las cartas registradas
        public function listarCartas()
        {
            try {
                $consulta = "SELECT * FROM cartas";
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

        //inserta una carta opuesta vinculada a una carta normal
        public function guardarCartasOpuestas($idCarta, $nombreCarta, $mensajeCarta, $fotoCarta)
        {
            try {
                $consulta = "INSERT INTO cartas_opuestas (idCarta, Nombre, Mensaje, Foto) VALUES (?, ?, ?, ?)";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("isss", $idCarta, $nombreCarta, $mensajeCarta, $fotoCarta);
                $resultado = $stmt->execute();
                $stmt->close();

                return (bool) $resultado;
            } catch (mysqli_sql_exception $e) {
                $this->errores($e);
            }

            return false;
        }

        //obtiene todas las cartas que pertenecen a una categoria concreta
        public function listarCartasCategoria($idCategoria)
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
                $this->errores($e);
            }

            return false;
        }

        //busca una carta normal por su id
        public function obtenerCarta($idCarta)
        {
            try {
                $consulta = "SELECT * FROM cartas WHERE idCarta = ?";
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

        //actualiza el nombre, mensaje y foto de una carta normal
        public function modificarCarta($idCarta, $nombreCarta, $mensajeCarta, $fotoCarta)
        {
            try {
                $consulta = "UPDATE cartas SET Nombre = ?, Mensaje = ?, Foto = ? WHERE idCarta = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("sssi", $nombreCarta, $mensajeCarta, $fotoCarta, $idCarta);
                $resultado = $stmt->execute();
                $stmt->close();

                return (bool) $resultado;
            } catch (mysqli_sql_exception $e) {
                $this->errores($e);
            }

            return false;
        }

        //elimina una carta normal usando su id
        public function borrarCarta($idCarta)
        {
            try {
                $consulta = "DELETE FROM cartas WHERE idCarta = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("i", $idCarta);
                $resultado = $stmt->execute();
                $stmt->close();

                return (bool) $resultado;
            } catch (mysqli_sql_exception $e) {
                $this->errores($e);
            }

            return false;
        }

        //devuelve las cartas opuestas asociadas a una carta normal
        public function listarCartasOpuestas($idCarta)
        {
            try {
                $consulta = "SELECT * FROM cartas_opuestas WHERE idCarta = ?";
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

        //busca una carta opuesta por su id
        public function obtenerCartaOpuesta($idCartaOpuesta)
        {
            try {
                $consulta = "SELECT * FROM cartas_opuestas WHERE idCartaOpuesta = ?";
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

        //actualiza el nombre, mensaje y foto de una carta opuesta
        public function modificarCartaOpuesta($idCartaOpuesta, $nombreCarta, $mensajeCarta, $fotoCarta)
        {
            try {
                $consulta = "UPDATE cartas_opuestas SET Nombre = ?, Mensaje = ?, Foto = ? WHERE idCartaOpuesta = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("sssi", $nombreCarta, $mensajeCarta, $fotoCarta, $idCartaOpuesta);
                $resultado = $stmt->execute();
                $stmt->close();

                return (bool) $resultado;
            } catch (mysqli_sql_exception $e) {
                $this->errores($e);
            }

            return false;
        }

        //elimina una carta opuesta usando su id
        public function borrarCartaOpuesta($idCartaOpuesta)
        {
            try {
                $consulta = "DELETE FROM cartas_opuestas WHERE idCartaOpuesta = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("i", $idCartaOpuesta);
                $resultado = $stmt->execute();
                $stmt->close();

                return (bool) $resultado;
            } catch (mysqli_sql_exception $e) {
                $this->errores($e);
            }

            return false;
        }

        //obtiene todas las dificultades con su cuadricula y tiempo ordenadas por id
        public function listarDificultades()
        {
            try {
                $consulta = "SELECT idDificultad, Nombre, Cuadricula, Tiempo FROM dificultad ORDER BY idDificultad ASC";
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

        //devuelve en orden aleatorio las cartas de una categoria junto con sus cartas opuestas
        public function cartasCategoria(int $idCategoria)
        {
            try {
                $consulta = "SELECT 
                                c.idCarta,
                                c.idCategoria,
                                c.Nombre,
                                c.Mensaje,
                                c.Foto,
                                co.idCartaOpuesta,
                                co.Nombre AS nombreCartaOpuesta,
                                co.Mensaje AS mensajeCartaOpuesta,
                                co.Foto AS fotoCartaOpuesta
                            FROM cartas AS c
                            INNER JOIN cartas_opuestas AS co ON c.idCarta = co.idCarta
                            WHERE c.idCategoria = ?
                            ORDER BY RAND()";

                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("i", $idCategoria);
                $stmt->execute();
                $resultado = $stmt->get_result();

                $arreglo = [];
                while ($fila = $resultado->fetch_assoc()) {
                    $arreglo[] = $fila;
                }
                $stmt->close();

                return $arreglo;
            } catch (mysqli_sql_exception $e) {
                $this->errores($e);
            }

            return [];
        }
    }
?>