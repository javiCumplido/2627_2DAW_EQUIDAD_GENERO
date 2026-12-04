<?php

    require __DIR__."/../config/configdb.php";

    class M_Cartas extends Conexion{

        //Metodo para insertar las categorias en la base de datos
        function guardarCategoria($categoria){
            
            try{
                //Consulta para insertar categorias en la base de datos
                $consulta = "INSERT INTO Categorias (nombre) VALUES ('$categoria')";
                $resultado = $this->conexion->query($consulta);
                
                if($resultado){
                    return true;
                }
                return false;

            }
            catch(mysqli_sql_exception $e){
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

            return false;

        }

        //Metodo para traernos todas las categorias de la base de datos
        function listarCategorias(){

            try{

                $consulta = "SELECT * FROM Categorias";
                $resultado = $this->conexion->query($consulta);

                $datos = [];

                while($fila=$resultado->fetch_assoc()){
                    $datos[]=$fila;
                }

                return $datos;
                
            }
            catch(mysqli_sql_exception $e){
                switch($e->getCode()){

                    case 1146:
                        echo "La tabla no existe";
                        break;

                    case 1054:
                        echo "La columna no existe";
                        break;

                    case 1064:
                        echo "Error en la sintaxis SQL";
                        break;

                    default:
                        echo "Error: ".$e->getMessage();
                        break;
                }
            }

            return false;

        }

        //Metodo para modificar las categorias
        function modificarCategorias(){
           
            //
            
        }

        //Metodo para insertar la cartas en la base de datos
        function guardarCartas($idCategoria,$nombreCarta,$mensajeCarta,$fotoCarta){
            
            try{

                //Consulta para insertar cartas en la base de datos
                $consulta = "INSERT INTO Cartas (idCategoria,nombre,mensaje,foto) VALUES ($idCategoria,'$nombreCarta','$mensajeCarta','$fotoCarta')";
                $resultado = $this->conexion->query($consulta);

                if($resultado){
                    return true;
                }
                return false;

            }
            catch(mysqli_sql_exception $e){
                switch($e->getCode()){

                    case 1452:
                        echo "La categoria no existe";
                        break;

                    case 1048:
                        echo "No puedes dejar un campo vacio";
                        break;

                    case 1406:
                        echo "El texto introducido es demasiado largo";
                        break;

                    case 1064:
                        echo "Error en la sintaxis SQL";
                        break;

                    default:
                        echo "Error: ".$e->getMessage();
                        break;
                }
            }

            return false;

        }

        //Metodo para traernos todas las cartas de la base de datos 
        function listarCartas(){

            try{

                $consulta = "SELECT * FROM Cartas";
                $resultado = $this->conexion->query($consulta);

                $datos = [];

                while($fila=$resultado->fetch_assoc()){
                    $datos[]=$fila;
                }

                return $datos;

            }
            catch(mysqli_sql_exception $e){
                switch($e->getCode()){

                    case 1146:
                        echo "La tabla no existe";
                        break;

                    case 1054:
                        echo "La columna no existe";
                        break;

                    default:
                        echo "Error: ".$e->getMessage();
                        break;
                }
            }

            return false;
            
        }

        //Metodo para guardar las cartas opuestas en la base de datos
        function guardarCartasOpuestas($idCarta,$nombreCarta,$mensajeCarta,$fotoCarta){

            try{

                $consulta = "INSERT INTO CartasOpuestas (idCarta,nombre,mensaje,foto) VALUES ($idCarta,'$nombreCarta','$mensajeCarta','$fotoCarta')";
                $resultado = $this->conexion->query($consulta);

                if($resultado){
                    return true;
                }
                return false;

            }
            catch(mysqli_sql_exception $e){
                switch($e->getCode()){

                    case 1452:
                        echo "La carta relacionada no existe";
                        break;

                    case 1048:
                        echo "No puedes dejar un campo vacio";
                        break;

                    case 1406:
                        echo "El texto introducido es demasiado largo";
                        break;

                    case 1064:
                        echo "Error en la sintaxis SQL";
                        break;

                    default:
                        echo "Error: ".$e->getMessage();
                        break;
                }
            }

            return false;

        }

    }

?>
