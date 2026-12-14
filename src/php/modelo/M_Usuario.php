<?php
    
    require __DIR__."/../config/configdb.php";

    Class M_Usuario extends Conexion{

        //Creo esta funcion privada para no tener que crearla cada vez que llamemos al catch
        private function errores(mysqli_sql_exception $e){
            switch($e->getCode()){
                case 1062:
                    echo "Ese nickname ya está en uso";
                    break;
                case 1048:
                    echo "No puedes dejar un campo vacio";
                    break;
                case 1364:
                    echo "Falta introducir un campo obligatorio";
                    break;
                case 1406:
                    echo "El texto introducido es demasiado largo (máximo 15 caracteres para el nickname)";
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
                    echo "Error: ".$e->getMessage();
                    break;
            }
        }

        public function registrar($nickname, $password){
            try{
                $this->conexion->begin_transaction();

                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $nicknameEsc = $this->conexion->real_escape_string($nickname);
                $pwEsc = $this->conexion->real_escape_string($passwordHash);

                $sqlUsuario = "INSERT INTO usuario (nickname, pw, Admin) VALUES ('$nicknameEsc', '$pwEsc', b'0')";
                $this->conexion->query($sqlUsuario);

                $idUsuario = $this->conexion->insert_id;
                $sqlJugador = "INSERT INTO jugador (idUsuario, puntuacionTotal) VALUES ($idUsuario, 0)";
                $this->conexion->query($sqlJugador);

                $this->conexion->commit();
                return true;
            }
            catch(mysqli_sql_exception $e){
                $this->conexion->rollback();
                $this->errores($e);
                return false;
            }
        }
        public function buscarUsuario($nickname){
            try{
                $stmt = $this->conexion->prepare("SELECT * FROM usuario WHERE nickname = ?");
                $stmt->bind_param("s", $nickname);
                $stmt->execute();
                $resultado = $stmt->get_result();
                return $resultado->fetch_assoc();
            }
            catch(mysqli_sql_exception $e){
                $this->errores($e);
            }
        }

        public function comprobarAdmin($idUsuario){
            try{
                //Esta consulta comprueba si existe por lo menos una fila con ese idUsuario en la tabla Admin
                //Devuelve true o false
                $stmt = $this->conexion->prepare("SELECT COUNT(*) > 0 AS existe_admin FROM admin WHERE idUsuario = ?");
                $stmt->bind_param("i", $idUsuario);
                $stmt->execute();
                $resultado = $stmt->get_result();
                $fila = $resultado->fetch_assoc();
                return $fila["existe_admin"];
            }catch(mysqli_sql_exception $e){
                $this->errores($e);
            }
        }

        public function listarUsuarios(){
            try{

                $consulta = "SELECT * FROM usuario ORDER BY idUsuario";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->execute();
                $resultado = $stmt->get_result();

                $datos = [];

                while($fila = $resultado->fetch_assoc()){
                    $datos[] = $fila;
                }

                $stmt->close();

                return $datos;

            }catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;
        }

        public function obtenerUsuario($idUsuario){
            try{
                
                $consulta =  "SELECT * FROM usuario WHERE idUsuario = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("i", $idUsuario);
                $stmt->execute();
                $resultado = $stmt->get_result();
                $stmt->close();

                if($resultado && $resultado->num_rows > 0){
                    return $resultado->fetch_assoc();
                }
                return false;

            }catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;
        }

        public function borrarUsuario($idUsuario){
            try{

                $consulta = "DELETE FROM usuario WHERE idUsuario = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("i", $idUsuario);
                $resultado = $stmt->execute();
                $stmt->close();

                if($resultado){
                    return true;
                }
                return false;
            }catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;
        }

        public function asignarAdmin($idUsuario){
            try{

                $consulta = "UPDATE usuario SET admin = 1 WHERE idUsuario = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("i", $idUsuario);
                $resultado = $stmt->execute();
                $stmt->close();

                if($resultado){
                    $consulta = "INSERT INTO admin (idUsuario, superAdmin) VALUES (?, ?)";
                    $superAdmin = 0;
                    $stmt = $this->conexion->prepare($consulta);
                    $stmt->bind_param("ii", $idUsuario, $superAdmin);
                    $resultado2 = $stmt->execute();
                    $stmt->close();

                    if($resultado2){
                        return true;
                    }

                    return false;
                }

                return false;

                
            }catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;
        }

    }

?>