<?php

    require __DIR__."/../config/configdb.php";

    class M_Cartas extends Conexion{

        //Creo esta funcion privada para no tener que crearla cada vez que llamemos al catch
        private function errores(mysqli_sql_exception $e){
            switch($e->getCode()){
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
                    echo "Error: ".$e->getMessage();
                    break;
            }
        }

        //Metodo para insertar las categorias en la base de datos
        public function guardarCategoria($categoria){
            
            try{
                //Consulta para insertar categorias en la base de datos
                $consulta = "INSERT INTO categorias (nombre) VALUES (?)";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("s", $categoria);
                $resultado = $stmt->execute();
                $stmt->close();
                
                if($resultado){
                    return true;
                }
                return false;

            }
            catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;

        }

        //Metodo para traernos todas las categorias de la base de datos
        public function listarCategorias(){

            try{

                $consulta = "SELECT * FROM categorias ORDER BY idCategoria DESC";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->execute();
                $resultado = $stmt->get_result();

                $datos = [];

                while($fila = $resultado->fetch_assoc()){
                    $datos[] = $fila;
                }

                $stmt->close();

                return $datos;
                
            }
            catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;

        }

        //Metodo para traernos una categoria en concreto por su id
        public function obtenerCategoria($idCategoria){

            try{

                $consulta = "SELECT * FROM categorias WHERE idCategoria = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("i", $idCategoria);
                $stmt->execute();
                $resultado = $stmt->get_result();
                $stmt->close();

                if($resultado && $resultado->num_rows > 0){
                    return $resultado->fetch_assoc();
                }
                return false;

            }
            catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;

        }

        //Metodo para modificar las categorias
        public function modificarCategoria($idCategoria, $categoria){
           
            try{

                //Consulta para actualizar la categoria en la base de datos
                $consulta = "UPDATE categorias SET nombre = ? WHERE idCategoria = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("si", $categoria, $idCategoria);
                $resultado = $stmt->execute();
                $stmt->close();

                if($resultado){
                    return true;
                }
                return false;

            }
            catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;
            
        }

        //Metodo para borrar las categorias en la base de datos
        public function borrarCategoria($idCategoria){

            try{

                //Consulta para borrar categorias en la base de datos
                $consulta = "DELETE FROM categorias WHERE idCategoria = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("i", $idCategoria);
                $resultado = $stmt->execute();
                $stmt->close();

                if($resultado){
                    return true;
                }
                return false;

            }
            catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;

        }

        //Metodo para insertar la cartas en la base de datos
        public function guardarCartas($idCategoria, $nombreCarta, $mensajeCarta, $fotoCarta){
            
            try{

                //Consulta para insertar cartas en la base de datos
                $consulta = "INSERT INTO cartas (idCategoria, nombre, mensaje, foto) VALUES (?, ?, ?, ?)";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("isss", $idCategoria, $nombreCarta, $mensajeCarta, $fotoCarta);
                $resultado = $stmt->execute();
                $stmt->close();

                if($resultado){
                    return true;
                }
                return false;

            }
            catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;

        }

        //Metodo para traernos todas las cartas de la base de datos 
        public function listarCartas(){

            try{

                $consulta = "SELECT * FROM cartas";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->execute();
                $resultado = $stmt->get_result();

                $datos = [];

                while($fila = $resultado->fetch_assoc()){
                    $datos[] = $fila;
                }

                $stmt->close();

                return $datos;

            }
            catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;
            
        }

        //Metodo para guardar las cartas opuestas en la base de datos
        public function guardarCartasOpuestas($idCarta, $nombreCarta, $mensajeCarta, $fotoCarta){

            try{

                $consulta = "INSERT INTO cartasopuestas (idCarta, nombre, mensaje, foto) VALUES (?, ?, ?, ?)";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("isss", $idCarta, $nombreCarta, $mensajeCarta, $fotoCarta);
                $resultado = $stmt->execute();
                $stmt->close();

                if($resultado){
                    return true;
                }
                return false;

            }
            catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;

        }

        //Metodo para traernos todas las cartas de una categoria en concreto
        public function listarCartasCategoria($idCategoria){

            try{

                $consulta = "SELECT * FROM cartas WHERE idCategoria = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("i", $idCategoria);
                $stmt->execute();
                $resultado = $stmt->get_result();

                $datos = [];

                while($fila = $resultado->fetch_assoc()){
                    $datos[] = $fila;
                }

                $stmt->close();

                return $datos;

            }
            catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;

        }

        //Metodo para traernos una carta en concreto por su id
        public function obtenerCarta($idCarta){

            try{

                $consulta = "SELECT * FROM cartas WHERE idCarta = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("i", $idCarta);
                $stmt->execute();
                $resultado = $stmt->get_result();
                $stmt->close();

                if($resultado && $resultado->num_rows > 0){
                    return $resultado->fetch_assoc();
                }
                return false;

            }
            catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;

        }

        //Metodo para modificar una carta en la base de datos
        public function modificarCarta($idCarta, $nombreCarta, $mensajeCarta, $fotoCarta){

            try{

                $consulta = "UPDATE cartas SET nombre = ?, mensaje = ?, foto = ? WHERE idCarta = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("sssi", $nombreCarta, $mensajeCarta, $fotoCarta, $idCarta);
                $resultado = $stmt->execute();
                $stmt->close();

                if($resultado){
                    return true;
                }
                return false;

            }
            catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;

        }

        //Metodo para borrar una carta en la base de datos
        public function borrarCarta($idCarta){

            try{

                $consulta = "DELETE FROM cartas WHERE idCarta = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("i", $idCarta);
                $resultado = $stmt->execute();
                $stmt->close();

                if($resultado){
                    return true;
                }
                return false;

            }
            catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;

        }

        //Metodo para traernos todas las cartas opuestas de una carta en concreto
        public function listarCartasOpuestas($idCarta){

            try{

                $consulta = "SELECT * FROM cartasopuestas WHERE idCarta = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("i", $idCarta);
                $stmt->execute();
                $resultado = $stmt->get_result();

                $datos = [];

                while($fila = $resultado->fetch_assoc()){
                    $datos[] = $fila;
                }

                $stmt->close();

                return $datos;

            }
            catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;

        }

        //Metodo para traernos una carta opuesta en concreto por su id
        public function obtenerCartaOpuesta($idCartaOpuesta){

            try{

                $consulta = "SELECT * FROM cartasopuestas WHERE idCartaOpuesta = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("i", $idCartaOpuesta);
                $stmt->execute();
                $resultado = $stmt->get_result();
                $stmt->close();

                if($resultado && $resultado->num_rows > 0){
                    return $resultado->fetch_assoc();
                }
                return false;

            }
            catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;

        }

        //Metodo para modificar una carta opuesta en la base de datos
        public function modificarCartaOpuesta($idCartaOpuesta, $nombreCarta, $mensajeCarta, $fotoCarta){

            try{

                $consulta = "UPDATE cartasopuestas SET nombre = ?, mensaje = ?, foto = ? WHERE idCartaOpuesta = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("sssi", $nombreCarta, $mensajeCarta, $fotoCarta, $idCartaOpuesta);
                $resultado = $stmt->execute();
                $stmt->close();

                if($resultado){
                    return true;
                }
                return false;

            }
            catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;

        }

        //Metodo para borrar una carta opuesta en la base de datos
        public function borrarCartaOpuesta($idCartaOpuesta){

            try{

                $consulta = "DELETE FROM cartasopuestas WHERE idCartaOpuesta = ?";
                $stmt = $this->conexion->prepare($consulta);
                $stmt->bind_param("i", $idCartaOpuesta);
                $resultado = $stmt->execute();
                $stmt->close();

                if($resultado){
                    return true;
                }
                return false;

            }
            catch(mysqli_sql_exception $e){
                $this->errores($e);
            }

            return false;

        }

    }

?>