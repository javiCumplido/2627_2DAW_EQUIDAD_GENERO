<?php

    class Conexion{

        private $servidor="2dawgrupo03.esvirgua.org";
        private $usuario="user";
        private $password="Q64WUyy4tjedd^%t;
        private $bbdd="Prueba_Cartas";
        public $conexion;

        public function __construct(){
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $this->conexion = new mysqli($this->servidor,$this->usuario,$this->password,$this->bbdd);
        }

    }

?>
