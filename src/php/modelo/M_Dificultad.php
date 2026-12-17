<?php

require_once __DIR__ . "/../config/configdb.php";

class M_Dificultad extends Conexion {

    //muestra un mensaje legible segun el codigo de error de mysql
    private function errores(mysqli_sql_exception $e) {
        switch ($e->getCode()) {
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
                echo "Error: " . $e->getMessage();
                break;
        }
    }

    //obtiene todas las dificultades registradas en la base de datos
    public function obtenerDificultades(){
        try{
            $consulta = "SELECT * FROM dificultad";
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
            return false;
        }
    }

    //busca y devuelve una dificultad concreta a partir de su id
    public function obtenerDificultad($idDificultad){
        try{
            $consulta = "SELECT * FROM dificultad WHERE idDificultad = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("i", $idDificultad);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $stmt->close();

            if($resultado && $resultado->num_rows > 0){
                return $resultado->fetch_assoc();
            }
            return false;
        }catch(mysqli_sql_exception $e){
            $this->errores($e);
            return false;
        }
    }

    //actualiza el tamaño de la cuadricula y el tiempo de una dificultad
    public function modificarDificultad($idDificultad, $cuadricula, $tiempo){
        try{
            $consulta = "UPDATE dificultad SET cuadricula = ?, tiempo = ? WHERE idDificultad = ?";
            $stmt = $this->conexion->prepare($consulta);
            $stmt->bind_param("iii", $cuadricula, $tiempo, $idDificultad);
            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        }catch(mysqli_sql_exception $e){
            $this->errores($e);
            return false;
        }
    }
}
?>