<?php

require_once __DIR__ . "/../modelo/M_Usuario.php";
require_once __DIR__ . "/../modelo/M_Sala.php";

class C_Usuario
{
    private $modelo;
    public $vista;

    private function requiereAdmin()
    {
        if (($_SESSION['admin'] ?? false) !== true) {
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
            $this->vista = __DIR__ . "/../vista/v_accesoDenegado.php";
            return false;
        }
        return true;
    }

    private function requiereSuperAdmin()
    {
        if (!$this->requiereAdmin() || ($_SESSION['superAdmin'] ?? false) !== true) {
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=listarUsuarios";
            $this->vista = __DIR__ . "/../vista/v_accesoDenegado.php";
            return false;
        }
        return true;
    }

    public function __construct()
    {
        $this->modelo = new M_Usuario();
    }

    public function mostrarInicioSesionAdmin()
    {
        $this->vista = __DIR__ . "/../vista/v_inicioSesionAdmin.php";
    }

    public function accesoDenegado()
    {
        $this->vista = __DIR__ . "/../vista/v_accesoDenegado.php";
    }

    // formulario para dar de alta un jugador (admin normal) o un jugador o administrador normal (superadmin)
    public function mostrarAnadirUsuario()
    {
        if (!$this->requiereAdmin()) {
            return;
        }
        $this->vista = __DIR__ . "/../vista/v_anadirUsuario.php";

        return ['esSuperAdmin' => ($_SESSION['superAdmin'] ?? false) === true];
    }

    // da de alta el usuario del formulario; el admin normal solo puede crear jugadores
    public function guardarUsuario()
    {
        if (!$this->requiereAdmin()) {
            return;
        }
        $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarAnadirUsuario";
        $esSuperAdmin = ($_SESSION['superAdmin'] ?? false) === true;
        $nickname = trim($_POST["nickname"] ?? "");
        $password = trim($_POST["password"] ?? "");
        $rol = $esSuperAdmin ? ($_POST["rol"] ?? "jugador") : "jugador";

        if ($nickname === "" || $password === "") {
            $_SESSION["error"] = "No se ha introducido ningún dato";
            $this->vista = __DIR__ . "/../vista/v_error.php";
            return;
        }
        if ($rol !== "jugador" && $rol !== "admin") {
            $_SESSION["error"] = "El rol elegido no es valido";
            $this->vista = __DIR__ . "/../vista/v_error.php";
            return;
        }

        $ok = $rol === "admin" ? $this->modelo->crearAdmin($nickname, $password) : $this->modelo->registrar($nickname, $password);
        if ($ok) {
            $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=listarUsuarios";
            $_SESSION["mensaje"] = $rol === "admin" ? "Administrador creado correctamente" : "Jugador creado correctamente";
            $this->vista = __DIR__ . "/../vista/v_correcto.php";
        } else {
            $_SESSION["error"] = "Error al crear el usuario" . ($this->modelo->error ? ": " . $this->modelo->error : "");
            $this->vista = __DIR__ . "/../vista/v_error.php";
        }
    }

    // dice si el administrador conectado puede tocar ese usuario:
    // el admin normal solo jugadores, y el superadmin jugadores y administradores normales
    private function puedeGestionar($idUsuario)
    {
        $rol = $this->modelo->obtenerRol((int) $idUsuario);
        if ($rol === 'jugador') {
            return true;
        }

        return $rol === 'admin' && ($_SESSION['superAdmin'] ?? false) === true;
    }

    // formulario para cambiar el nickname o la contrasenna de un usuario
    public function mostrarEditarUsuario()
    {
        if (!$this->requiereAdmin()) {
            return;
        }
        $idUsuario = (int) ($_GET['id'] ?? 0);
        $usuario = $idUsuario > 0 ? $this->modelo->buscarUsuarioPorId($idUsuario) : false;
        if (!$usuario || !$this->puedeGestionar($idUsuario)) {
            $_SESSION["error"] = "No tienes permisos para editar este usuario";
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=listarUsuarios";
            $this->vista = __DIR__ . "/../vista/v_error.php";
            return;
        }
        $this->vista = __DIR__ . "/../vista/v_editarUsuario.php";

        return ['usuario' => $usuario];
    }

    // guarda los cambios del formulario de edicion; la contrasenna solo se cambia si se escribe una nueva
    public function guardarCambiosUsuario()
    {
        if (!$this->requiereAdmin()) {
            return;
        }
        $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=listarUsuarios";
        $idUsuario = (int) ($_POST['id'] ?? 0);
        $nickname = trim($_POST["nickname"] ?? "");
        $password = trim($_POST["password"] ?? "");

        if ($idUsuario <= 0 || !$this->puedeGestionar($idUsuario)) {
            $_SESSION["error"] = "No tienes permisos para editar este usuario";
            $this->vista = __DIR__ . "/../vista/v_accesoDenegado.php";
            return;
        }
        if ($nickname === "") {
            $_SESSION["error"] = "No se ha introducido ningún dato";
            $this->vista = __DIR__ . "/../vista/v_error.php";
            return;
        }

        $ok = $this->modelo->cambiarNombre($idUsuario, $nickname)
            && ($password === "" || $this->modelo->cambiarContrasena($idUsuario, $password));
        if ($ok) {
            if ((int) ($_SESSION['id'] ?? 0) === $idUsuario) {
                $_SESSION['nickname'] = $nickname;
            }
            $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=listarUsuarios";
            $_SESSION["mensaje"] = "Usuario modificado correctamente";
            $this->vista = __DIR__ . "/../vista/v_correcto.php";
        } else {
            $_SESSION["error"] = "Error al modificar el usuario" . ($this->modelo->error ? ": " . $this->modelo->error : "");
            $this->vista = __DIR__ . "/../vista/v_error.php";
        }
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

        return [
            'ranking' => $this->modelo->obtenerRanking() ?: [],
            'resumen' => $this->obtenerResumenJugador(),
        ];
    }

    private function obtenerResumenJugador()
    {
        $esJugador = ($_SESSION['admin'] ?? false) !== true && !empty($_SESSION['id']);
        if (!$esJugador) {
            return null;
        }

        $idJugador = (int) $_SESSION['id'];
        $ranking = $this->modelo->obtenerRanking() ?: [];
        $puesto = 0;
        $puntos = 0;
        foreach ($ranking as $posicion => $fila) {
            if ((int) $fila['id_jugador'] === $idJugador) {
                $puesto = $posicion + 1;
                $puntos = (int) $fila['puntuacion_total'];
                break;
            }
        }

        $modeloSala = new M_Sala();
        $resultados = $modeloSala->listarResultadosPorSala($idJugador) ?: [];
        $victorias = count(array_filter($resultados, fn ($r) => $r['estado'] === 'TERMINADA' && (int) $r['puesto'] === 1));

        return [
            'puesto' => $puesto,
            'totalJugadores' => count($ranking),
            'puntos' => $puntos,
            'salas' => count($resultados),
            'victorias' => $victorias,
        ];
    }

    public function mostrarHome()
    {
        $this->vista = __DIR__ . "/../vista/v_home.php";
    }

    public function configurarPerfil()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['id']) && empty($_SESSION['nickname'])) {
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador";
            $this->vista = __DIR__ . "/../vista/v_accesoDenegado.php";
            return;
        }
        $this->vista = __DIR__ . "/../vista/v_configurarPerfil.php";
    }

    public function mostrarHomeUsuario()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['id']) && empty($_SESSION['nickname'])) {
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador";
            $this->vista = __DIR__ . "/../vista/v_accesoDenegado.php";
            return;
        }
        $this->vista = __DIR__ . "/../vista/v_homeUsuario.php";
    }

    public function registrar()
    {
        $nickname = trim($_POST["nickname"] ?? "");
        $password = $_POST["password"] ?? "";
        $repetir = $_POST["repetir"] ?? "";

        if ($password === $repetir) {
            $idNuevo = $this->modelo->registrar($nickname, $password);
            if ($idNuevo) {
                $_SESSION["id"] = $idNuevo;
                $_SESSION["nickname"] = $nickname;
                $_SESSION["admin"] = false;
                $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
                $_SESSION["mensaje"] = "Usuario registrado con éxito";
                $this->vista = __DIR__ . "/../vista/v_correcto.php";
            } else {
                $_SESSION["error"] = "Error al registrar usuario" . ($this->modelo->error ? ": " . $this->modelo->error : "");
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
        $nickname = $_POST["nickname"] ?? "";
        $password = $_POST["password"] ?? "";
        $usuario = $this->modelo->buscarUsuario($nickname);

        if ($usuario && password_verify($password, $usuario["password"])) {
            $admin = $this->modelo->comprobarAdmin($usuario["id"]);

            if (!$admin) {
                $datosJugador = $this->modelo->obtenerJugador($usuario["id"]);
                if ($datosJugador) {
                    $_SESSION["id"] = $usuario["id"];
                    $_SESSION["nickname"] = $usuario["nickname"];
                    $_SESSION["admin"] = false;
                    $_SESSION["fotoActual"] = $usuario["foto"];
                    $_SESSION["puntuacionTotal"] = $datosJugador["puntuacion_total"];
                    $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
                    $_SESSION["mensaje"] = "Sesión iniciada correctamente";
                    $this->vista = __DIR__ . "/../vista/v_correcto.php";
                    return;
                }
            }
        }

        $_SESSION["error"] = "Error al iniciar sesión" . ($this->modelo->error ? ": " . $this->modelo->error : "");
        $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador";
        $this->vista = __DIR__ . "/../vista/v_error.php";
    }

    public function iniciarSesionAdmin()
    {
        $nickname = $_POST["nickname"] ?? "";
        $password = $_POST["password"] ?? "";
        $usuario = $this->modelo->buscarUsuario($nickname);

        if ($usuario && password_verify($password, $usuario["password"])) {
            $admin = $this->modelo->comprobarAdmin($usuario["id"]);
            if ($admin) {
                $_SESSION["id"] = $usuario["id"];
                $_SESSION["nickname"] = $usuario["nickname"];
                $_SESSION["admin"] = true;
                $_SESSION["superAdmin"] = $this->modelo->obtenerRol($usuario["id"]) === 'superadmin';
                $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
                $_SESSION["mensaje"] = "Sesión de admin iniciada correctamente";
                $this->vista = __DIR__ . "/../vista/v_correcto.php";
                return;
            }
        }

        $_SESSION["error"] = "Error al iniciar sesión" . ($this->modelo->error ? ": " . $this->modelo->error : "");
        $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
        $this->vista = __DIR__ . "/../vista/v_error.php";
    }

    public function cerrarSesion()
    {
        $eraAdmin = ($_SESSION['admin'] ?? false) === true;
        session_destroy();
        $_SESSION = [];

        $this->vista = $eraAdmin
            ? __DIR__ . "/../vista/v_inicioSesionAdmin.php"
            : __DIR__ . "/../vista/v_cerrarSesion.php";
    }

    public function listarUsuarios()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $this->vista = __DIR__ . "/../vista/v_listarUsuarios.php";

        // el superadmin lleva tambien a los administradores normales
        if (($_SESSION['superAdmin'] ?? false) === true) {
            return array_merge($this->modelo->listarJugadores() ?: [], $this->modelo->listarAdmins() ?: []);
        }
        return $this->modelo->listarJugadores();
    }

    public function borrarUsuario()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=listarUsuarios";

        if (!isset($_POST['id'])) {
            $_SESSION["error"] = "Error al borrar usuario" . ($this->modelo->error ? ": " . $this->modelo->error : "");
            $this->vista = __DIR__ . "/../vista/v_error.php";
            return;
        }

        $idUsuario = (int) $_POST['id'];
        $rolObjetivo = $this->modelo->obtenerRol($idUsuario);
        $esSuperAdmin = ($_SESSION['superAdmin'] ?? false) === true;
        $permitido = $esSuperAdmin ? in_array($rolObjetivo, ['admin', 'jugador'], true) : $rolObjetivo === 'jugador';

        if (!$permitido) {
            $_SESSION["error"] = "No tienes permisos para borrar este usuario";
            $this->vista = __DIR__ . "/../vista/v_accesoDenegado.php";
            return;
        }

        if ($this->modelo->borrarUsuario($idUsuario)) {
            $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=listarUsuarios";
            $_SESSION["mensaje"] = "Usuario eliminado correctamente";
            $this->vista = __DIR__ . "/../vista/v_correcto.php";
        } else {
            $_SESSION["error"] = "Error al borrar usuario" . ($this->modelo->error ? ": " . $this->modelo->error : "");
            $this->vista = __DIR__ . "/../vista/v_error.php";
        }
    }

    public function crearAdmin()
    {
        if (!$this->requiereSuperAdmin()) {
            return;
        }

        $nickname = trim($_POST["nickname"] ?? "");
        $password = trim($_POST["password"] ?? "");

        if ($nickname !== "" && $password !== "" && $this->modelo->crearAdmin($nickname, $password)) {
            $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=listarUsuarios";
            $_SESSION["mensaje"] = "Admin creado correctamente";
            $this->vista = __DIR__ . "/../vista/v_correcto.php";
        } else {
            $_SESSION["error"] = "Error al añadir admin" . ($this->modelo->error ? ": " . $this->modelo->error : "");
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=listarUsuarios";
            $this->vista = __DIR__ . "/../vista/v_error.php";
        }
    }

    public function cambiarNombre()
    {
        $nickname = trim($_POST["nickname"] ?? "");
        $idUsuario = $_SESSION['id'] ?? null;

        if ($idUsuario && $nickname !== "" && $this->modelo->cambiarNombre($idUsuario, $nickname)) {
            $_SESSION['nickname'] = $nickname;
            $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
            $_SESSION["mensaje"] = "Nombre modificado correctamente";
            $this->vista = __DIR__ . "/../vista/v_correcto.php";
        } else {
            $_SESSION["error"] = "Error al modificar nombre" . ($this->modelo->error ? ": " . $this->modelo->error : "");
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
            $this->vista = __DIR__ . "/../vista/v_error.php";
        }
    }

    public function cambiarContrasena()
    {
        $nickname = $_SESSION["nickname"] ?? "";
        $idUsuario = $_SESSION['id'] ?? 0;
        $passwordActual = $_POST["passwordActual"] ?? "";
        $passwordNueva = $_POST["passwordNueva"] ?? "";

        $usuario = $this->modelo->buscarUsuario($nickname);

        if ($usuario && password_verify($passwordActual, $usuario['password']) && $this->modelo->cambiarContrasena($idUsuario, $passwordNueva)) {
            $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
            $_SESSION["mensaje"] = "Contraseña modificada correctamente";
            $this->vista = __DIR__ . "/../vista/v_correcto.php";
        } else {
            $_SESSION["error"] = "Error al modificar contraseña" . ($this->modelo->error ? ": " . $this->modelo->error : "");
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
            $this->vista = __DIR__ . "/../vista/v_error.php";
        }
    }

    public function actualizarFotoPerfil()
    {
        $idUsuario = $_SESSION['id'] ?? 0;
        if ($idUsuario <= 0) {
            $_SESSION["error"] = "Error al modificar foto";
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
            $this->vista = __DIR__ . "/../vista/v_error.php";
            return;
        }

        if (($_POST['accionFoto'] ?? '') === 'eliminar') {
            if ($this->modelo->guardarRutaFoto($idUsuario, null)) {
                $_SESSION["fotoActual"] = null;
                $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                $_SESSION["mensaje"] = "Foto eliminada correctamente";
                $this->vista = __DIR__ . "/../vista/v_correcto.php";
            } else {
                $_SESSION["error"] = "Error al eliminar foto" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                $this->vista = __DIR__ . "/../vista/v_error.php";
            }
            return;
        }

        if (!isset($_FILES["fotoPerfil"]) || $_FILES["fotoPerfil"]["error"] !== UPLOAD_ERR_OK) {
            $_SESSION["error"] = "Error al modificar foto";
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
            $this->vista = __DIR__ . "/../vista/v_error.php";
            return;
        }

        $foto = $_FILES['fotoPerfil'];
        $tamanoMax = 2 * 1024 * 1024;
        if ($foto['size'] >= $tamanoMax) {
            $_SESSION["error"] = "La imagen supera el tamaño máximo de 2 MB";
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
            $this->vista = __DIR__ . "/../vista/v_error.php";
            return;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($foto['tmp_name']);
        $permitidos = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        if (!array_key_exists($mimeType, $permitidos)) {
            $_SESSION["error"] = "Formato de imagen no permitido";
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
            $this->vista = __DIR__ . "/../vista/v_error.php";
            return;
        }

        // el archivo se guarda en la carpeta del proyecto; en la base se guarda la ruta tal como la usa la web
        $carpetaFotos = __DIR__ . '/../../img/uploads/perfiles/';
        if (!is_dir($carpetaFotos)) {
            mkdir($carpetaFotos, 0755, true);
        }

        $nombreFoto = uniqid('avatar_', true) . '.' . $permitidos[$mimeType];
        $rutaFinal = 'img/uploads/perfiles/' . $nombreFoto;
        if (!move_uploaded_file($foto['tmp_name'], $carpetaFotos . $nombreFoto)) {
            $_SESSION["error"] = "Error al modificar foto";
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
            $this->vista = __DIR__ . "/../vista/v_error.php";
            return;
        }

        if ($this->modelo->guardarRutaFoto($idUsuario, $rutaFinal)) {
            $_SESSION["fotoActual"] = $rutaFinal;
            $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
            $_SESSION["mensaje"] = "Foto modificada correctamente";
            $this->vista = __DIR__ . "/../vista/v_correcto.php";
        } else {
            $_SESSION["error"] = "Error al modificar foto" . ($this->modelo->error ? ": " . $this->modelo->error : "");
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
            $this->vista = __DIR__ . "/../vista/v_error.php";
        }
    }
}