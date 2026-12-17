<?php

    require_once __DIR__ . "/../modelo/M_Usuario.php";

    class C_Usuario
    {
        private $modelo;
        public $vista;

        //instancia el modelo de usuario al crear el controlador
        public function __construct()
        {
            $this->modelo = new M_Usuario();
        }

        //carga la vista de inicio de sesion del administrador
        public function mostrarInicioSesionAdmin()
        {
            $this->vista = __DIR__ . "/../vista/v_inicioSesionAdmin.php";
        }

        public function accesoDenegado()
        {
            $this->vista = __DIR__ . "/../vista/v_accesoDenegado.php";
        }

        // public function mostrarRegistrarAdmin()
        // {
        //     $this->vista = __DIR__ . "/../vista/v_registroAdmin.php";
        // }

        //carga la vista del formulario para añadir un administrador nuevo
        public function mostrarAnadirAdmin()
        {
            $this->vista = __DIR__ . "/../vista/v_anadirAdmin.php";
        }

        //carga la vista de inicio de sesion del jugador
        public function mostrarInicioSesionJugador()
        {
            $this->vista = __DIR__ . "/../vista/v_inicioSesionJugador.php";
        }

        //carga la vista del formulario de registro para jugadores
        public function mostrarRegistrarJugador()
        {
            $this->vista = __DIR__ . "/../vista/v_registroJugador.php";
        }

        //carga la vista de informacion sobre nosotros
        public function mostrarSobreNosotros()
        {
            $this->vista = __DIR__ . "/../vista/v_sobreNosotros.php";
        }

        //carga la vista de estadisticas e historial
        public function mostrarEstadisticas()
        {
            $this->vista = __DIR__ . "/../vista/v_estadisticas.php";
        }

        //carga la pagina de inicio principal
        public function mostrarHome()
        {
            $this->vista = __DIR__ . "/../vista/v_home.php";
        }

        //carga la vista de configuracion del perfil
        public function configurarPerfil()
        {
            $this->vista = __DIR__ . "/../vista/v_configurarPerfil.php";
        }

        //carga la pagina de inicio del usuario logueado
        public function mostrarHomeUsuario()
        {
            $this->vista = __DIR__ . "/../vista/v_homeUsuario.php";
        }

        //comprueba las contraseñas, registra un jugador nuevo y guarda sus datos en sesion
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

        //verifica el usuario y la contraseña, comprueba que no sea admin e inicia sesion como jugador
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
                        $_SESSION["fotoActual"] = $usuario["foto"];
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

        //verifica credenciales y comprueba el permiso de administrador para iniciar sesion en el panel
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

        //destruye la sesion activa y carga la vista de despedida
        public function cerrarSesion()
        {
            session_destroy();
            $this->vista = __DIR__ . "/../vista/v_cerrarSesion.php";
        }

        //obtiene todos los usuarios de la base de datos y carga la vista del listado
        function listarUsuarios()
        {

            $this->vista = __DIR__ . "/../vista/v_listarUsuarios.php";

            $modelo = new M_Usuario();
            $datos = $modelo->listarUsuarios();

            return $datos;
        }

        //borra un usuario a partir del id recibido por la url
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

        //recoge nickname y contraseña del formulario y da de alta un nuevo administrador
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

        //actualiza el nickname del usuario en la base de datos y en la sesion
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

        //verifica la contraseña actual y guarda la nueva en la base de datos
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

        //valida el tamaño y tipo de imagen, la mueve a la carpeta de perfiles y guarda su ruta
        public function actualizarFotoPerfil(){
            if(isset($_FILES["fotoPerfil"]) && $_FILES["fotoPerfil"]["error"] === UPLOAD_ERR_OK){
                $foto = $_FILES['fotoPerfil'];

                $tamañoMax = 2 * 1024 * 1024;
                if($foto['size'] < $tamañoMax){
                    $finfo = new finfo(FILEINFO_MIME_TYPE); //Guarda la información de la foto
                    $mimeType = $finfo->file($foto['tmp_name']); //Guarda el tipo de imagen
                    //Array con tipos de imagen y su extension
                    $permitidos = [
                        'image/jpeg' => 'jpg',
                        'image/png'  => 'png',
                        'image/webp' => 'webp'
                    ];

                    if(array_key_exists($mimeType, $permitidos)){
                        $directorioDestino = 'img/uploads/perfiles/';
                        //Si no existe el directorio, lo crea con permisos wrr y recursivamente (indicado por true)
                        if (!is_dir($directorioDestino)) {
                            mkdir($directorioDestino, 0755, true);
                        }

                        $extension = $permitidos[$mimeType];
                        $nombreUnico = uniqid('avatar_', true) . '.' . $extension;
                        $rutaFinal = $directorioDestino . $nombreUnico;

                        if(move_uploaded_file($foto['tmp_name'], $rutaFinal)){
                            $idUsuario = $_SESSION['id'];
                            $modelo = new M_Usuario();
                            $resultado = $modelo->guardarRutaFoto($idUsuario, $rutaFinal);

                            if($resultado){
                                $_SESSION["fotoActual"] = $rutaFinal;
                                $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                                $_SESSION["mensaje"] = "Foto modificada correctamente";
                                $this->vista = __DIR__ . "/../vista/v_correcto.php";
                            }else{
                                $_SESSION["error"] = "Error al modificar foto";
                                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                                $this->vista = __DIR__ . "/../vista/v_error.php";
                            }
                        }else{
                            $_SESSION["error"] = "Error al modificar foto";
                            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                            $this->vista = __DIR__ . "/../vista/v_error.php";
                        }
                    }else{
                        $_SESSION["error"] = "Error al modificar foto";
                        $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                        $this->vista = __DIR__ . "/../vista/v_error.php";
                    }
                }else{
                    $_SESSION["error"] = "Error al modificar foto";
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                    $this->vista = __DIR__ . "/../vista/v_error.php";
                }
            }else{
                $_SESSION["error"] = "Error al modificar foto";
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                $this->vista = __DIR__ . "/../vista/v_error.php";
            }
        }

    }
?>