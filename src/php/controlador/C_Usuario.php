<?php

    session_start();

    require_once __DIR__."/../modelo/M_Usuario.php";

    Class C_Usuario{
        private $modelo;
        public $vista;

        public function __construct(){
            $this->modelo = new M_Usuario();
        }

        public function mostrarInicioSesion(){
            $this->vista = __DIR__ . "/../vista/v_inicioSesion.php";
        }

        public function mostrarRegistrar(){
            $this->vista = __DIR__ . "/../vista/v_registro.php";
        }

        public function registrar(){
            $nickname = $_POST["nickname"];
            $password = $_POST["password"];
            $repetir = $_POST["repetir"];
            if($password == $repetir){
                if($this->modelo->registrar($nickname, $password)){
                    echo "Usuario registrado con éxito";
                    echo "<br/>";
                    echo "<a href='index.php?controlador=C_Usuario&metodo=mostrarInicioSesion'>Siguiente</a>";
                }else{
                    echo "Error al registrar usuario";
                    echo "</br>";
                    echo "<a href='index.php?controlador=C_Usuario&metodo=mostrarRegistrar'>Volver</a>";
                }
            }else{
                echo "Las contraseñas no coinciden";
                echo "</br>";
                echo "<a href='index.php?controlador=C_Usuario&metodo=mostrarRegistrar'>Volver</a>";
            }   
        }

        public function iniciarSesion(){
            $nickname = $_POST["nickname"];
            $password = $_POST["password"];
            $usuario = $this->modelo->buscarUsuario($nickname);

            if($usuario && password_verify($password, $usuario["pw"])){
                $_SESSION["id"] = $usuario["idUsuario"];
                $_SESSION["nickname"] = $usuario["nickname"];
                echo "Sesión iniciada correctamente";
                echo "<a href='index.php'>Siguiente</a>";
            }else{
                echo "Error al iniciar sesión";
                echo "<br/>";
                echo "<a href='index.php?controlador=C_Usuario&metodo=mostrarInicioSesion'>Volver</a>";
            }
        }

        public function cerrarSesion(){
            session_destroy();
        }

    }

?>