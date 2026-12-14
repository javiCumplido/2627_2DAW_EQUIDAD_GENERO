<?php

    if (!class_exists('Conexion')) {

        class Conexion {

            private $servidor = "localhost";
            private $usuario = "root";
            private $password = "";
            private $bbdd = "prueba_cartas";
            public $conexion;

            public function __construct() {
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                $this->conexion = new mysqli($this->servidor, $this->usuario, $this->password, $this->bbdd);
            }

class Conexion
{
    private $servidor = "localhost";
    private $usuario = "user";
    private $password = "54d%u1dI8";
    private $bbdd = "Prueba_Cartas";
    public mysqli $conexion;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conexion = new mysqli($this->servidor, $this->usuario, $this->password, $this->bbdd);
        } catch (mysqli_sql_exception $e) {
            switch ($e->getCode()) {
                case 2002:
                    echo "No se pudo conectar";
                    break;
                default:
                    echo $e->getMessage();
            }
        }
    }

?>
}
