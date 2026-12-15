<?php

    require_once __DIR__ . "/../modelo/M_Usuario.php";

class C_Usuario
{
    private $modelo;
    public $vista;

    public function __construct()
    {
        $this->modelo = new M_Usuario();
    }

    public function mostrarInicioSesionAdmin()
    {
        $this->vista = __DIR__ . "/../vista/v_inicioSesionAdmin.php";
    }

    // public function mostrarRegistrarAdmin()
    // {
    //     $this->vista = __DIR__ . "/../vista/v_registroAdmin.php";
    // }

    public function mostrarAnadirAdmin()
    {
        $this->vista = __DIR__ . "/../vista/v_anadirAdmin.php";
    }

    public function mostrarInicioSesionJugador()
    {
        $this->vista = __DIR__ . "/../vista/v_inicioSesionJugador.php";
    }

    public function mostrarRegistrarJugador()
    {
        $this->vista = __DIR__ . "/../vista/v_registroJugador.php";
    }

    public function mostrarSobreNosotros()
    {
        $this->vista = __DIR__ . "/../vista/v_sobreNosotros.php";
    }

    public function mostrarEstadisticas()
    {
        $this->vista = __DIR__ . "/../vista/v_estadisticas.php";
    }

    public function mostrarHome()
    {
        $this->vista = __DIR__ . "/../vista/v_home.php";
    }

    public function configurarPerfil()
    {
        $this->vista = __DIR__ . "/../vista/v_configurarPerfil.php";
    }

    public function mostrarHomeUsuario()
    {
        $this->vista = __DIR__ . "/../vista/v_homeUsuario.php";
    }

    public function registrar()
    {
        $nickname = $_POST["nickname"];
        $password = $_POST["password"];
        $repetir = $_POST["repetir"];
        if ($password == $repetir) {
            $idNuevo = $this->modelo->registrar($nickname, $password);
            if ($idNuevo) {
                $_SESSION["id"] = $idNuevo;
                $_SESSION["nickname"] = $nickname;
                $_SESSION["admin"] = false;
                $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
                $_SESSION["mensaje"] = "Usuario registrado con éxito";
                $this->vista = __DIR__ . "/../vista/v_correcto.php";
            } else {
                $_SESSION["error"] = "Error al registrar usuario";
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarRegistrarJugador";
                $this->vista = __DIR__ . "/../vista/v_error.php";
            }
        } else {
            $_SESSION["error"] = "Las contraseñas no coinciden";
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarRegistrarJugador";
            $this->vista = __DIR__ . "/../vista/v_error.php";
        }
    }

    public function iniciarSesion()
    {
        $nickname = $_POST["nickname"];
        $password = $_POST["password"];
        $usuario = $this->modelo->buscarUsuario($nickname);

        if ($usuario && password_verify($password, $usuario["pw"])) {
            $admin = $this->modelo->comprobarAdmin($usuario["idUsuario"]);

            if (!$admin) {
                $datosJugador = $this->modelo->obtenerJugador($usuario["idUsuario"]);

                if ($datosJugador) {
                    $_SESSION["id"] = $usuario["idUsuario"];
                    $_SESSION["nickname"] = $usuario["nickname"];
                    $_SESSION["admin"] = false;
                    $_SESSION["puntuacionTotal"] = $datosJugador["puntuacionTotal"];
                    $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
                    $_SESSION["mensaje"] = "Sesión iniciada correctamente";
                    $this->vista = __DIR__ . "/../vista/v_correcto.php";
                } else {
                    $_SESSION["error"] = "Error al iniciar sesión";
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador";
                    $this->vista = __DIR__ . "/../vista/v_error.php";
                }
            } else {
                $_SESSION["error"] = "Error al iniciar sesión";
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador";
                $this->vista = __DIR__ . "/../vista/v_error.php";
            }
        } else {
            $_SESSION["error"] = "Error al iniciar sesión";
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador";
            $this->vista = __DIR__ . "/../vista/v_error.php";
        }
    }

    public function iniciarSesionAdmin()
    {
        $nickname = $_POST["nickname"];
        $password = $_POST["password"];
        $usuario = $this->modelo->buscarUsuario($nickname);

        if ($usuario && password_verify($password, $usuario["pw"])) {
            $admin = $this->modelo->comprobarAdmin($usuario["idUsuario"]);

            if ($admin) {
                $_SESSION["id"] = $usuario["idUsuario"];
                $_SESSION["nickname"] = $usuario["nickname"];
                $_SESSION["admin"] = true;
                $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
                $_SESSION["mensaje"] = "Sesión de admin iniciada correctamente";
                $this->vista = __DIR__ . "/../vista/v_correcto.php";
            } else {
                $_SESSION["error"] = "Error al iniciar sesión";
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
                $this->vista = __DIR__ . "/../vista/v_error.php";
            }
        } else {
            $_SESSION["error"] = "Error al iniciar sesión";
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
            $this->vista = __DIR__ . "/../vista/v_error.php";
        }
    }

    public function cerrarSesion()
    {
        session_destroy();
        $this->vista = __DIR__ . "/../vista/v_cerrarSesion.php";
    }

    function listarUsuarios()
    {

        $this->vista = __DIR__ . "/../vista/v_listarUsuarios.php";

        $modelo = new M_Usuario();
        $datos = $modelo->listarUsuarios();

        return $datos;
    }

    function borrarUsuario()
    {

        if (isset($_GET['id'])) {
            $idUsuario = $_GET['id'];

            if ($idUsuario != "") {
                $modelo = new M_Usuario();
                $resultado = $modelo->borrarUsuario($idUsuario);

                if ($resultado) {
                    echo "Usuario borrado correctamente";
                    echo "</br>";
                    echo "<a href='index.php?controlador=C_Usuario&metodo=listarUsuarios'>Volver</a>";
                } else {
                    echo "<br/>";
                    echo "<a href='index.php?controlador=C_Usuario&metodo=listarUsuarios'>Volver</a>";
                }
            } else {
                echo "No se ha introducido ningun dato";
                echo "<br/>";
                echo "<a href='index.php?controlador=C_Usuario&metodo=listarUsuarios'>Volver</a>";
            }
        }
    }

    function crearAdmin(){
        if(isset($_POST["nickname"]) && isset($_POST["password"])){
            $nickname = trim($_POST['nickname']);
            $password = trim($_POST['password']);

            if($nickname != "" && $password != ""){
                $modelo = new M_Usuario();
                $resultado = $modelo->crearAdmin($nickname, $password);

                if($resultado){
                    echo "Administrador añadido correctamente";
                    echo "<br/>";
                    echo "<a href='index.php?controlador=C_Usuario&metodo=listarUsuarios'>Volver</a>";
                }else{
                    echo "Error al añadir admin";
                    echo "<br/>";
                    echo "<a href='index.php?controlador=C_Usuario&metodo=listarUsuarios'>Volver</a>";
                }                     
            }else{
                echo "Error al añadir admin";
                echo "<br/>";
                echo "<a href='index.php?controlador=C_Usuario&metodo=listarUsuarios'>Volver</a>";
            }   
        }else{
            echo "Error al añadir admin";
            echo "<br/>";
            echo "<a href='index.php?controlador=C_Usuario&metodo=listarUsuarios'>Volver</a>";
        }
    }

    public function cambiarNombre(){
        if(isset($_POST["nickname"]) && isset($_SESSION['id'])){
            $nickname = trim($_POST['nickname']);
            $idUsuario = $_SESSION['id'];

            if($nickname != ""){
                $modelo = new M_Usuario();
                $resultado = $modelo->cambiarNombre($idUsuario, $nickname);

                if($resultado){
                    $_SESSION['nickname'] = $nickname;
                    $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                    $_SESSION["mensaje"] = "Nombre modificado correctamente";
                    $this->vista = __DIR__ . "/../vista/v_correcto.php";
                }else{
                    $_SESSION["error"] = "Error al modificar nombre";
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                    $this->vista = __DIR__ . "/../vista/v_error.php";
                }                     
            }else{
                $_SESSION["error"] = "Error al modificar nombre";
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                $this->vista = __DIR__ . "/../vista/v_error.php";
            }   
        }else{
            $_SESSION["error"] = "Error al modificar nombre";
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
            $this->vista = __DIR__ . "/../vista/v_error.php";
        }
    }

    public function cambiarContrasena(){
        $nickname = $_SESSION["nickname"];
        $idUsuario = $_SESSION['id'];
        $passwordActual = $_POST["passwordActual"];
        $passwordNueva = $_POST["passwordNueva"];

        $usuario = $this->modelo->buscarUsuario($nickname);

        if($usuario && password_verify($passwordActual, $usuario['pw'])){
            $modelo = new M_Usuario();
            $resultado = $modelo->cambiarContrasena($idUsuario, $passwordNueva);

            if($resultado){
                $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                $_SESSION["mensaje"] = "Contraseña modificada correctamente";
                $this->vista = __DIR__ . "/../vista/v_correcto.php";
            }else{
                $_SESSION["error"] = "Error al modificar contraseña";
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                $this->vista = __DIR__ . "/../vista/v_error.php";
            }
        }else{
            $_SESSION["error"] = "Error al modificar contraseña";
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
            $this->vista = __DIR__ . "/../vista/v_error.php";
        }
    }

}

