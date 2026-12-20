<?php

if (!class_exists('Conexion')) {
    // clase para conectar con la bd
    class Conexion
    {
        private $servidor = "localhost";
        private $usuario = "root";
        private $password = "";
        private $bbdd = "memory_equidad";
        public mysqli $conexion;

        public function __construct()
        {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $this->conexion = new mysqli(
                $this->servidor,
                $this->usuario,
                $this->password,
                $this->bbdd
            );
            $this->conexion->set_charset("utf8mb4");
        }
    }
}