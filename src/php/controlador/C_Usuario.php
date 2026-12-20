<?php

    require_once __DIR__ . "/../modelo/M_Usuario.php";
    require_once __DIR__ . "/../modelo/M_Sala.php";

class C_Usuario
{
    private $modelo;
    public $vista;

    //comprueba que la sesion sea de un administrador (normal o superadmin); si no, carga acceso denegado
    private function requiereAdmin()
    {
        if (($_SESSION['admin'] ?? false) !== true) {
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
            $this->vista = __DIR__ . "/../vista/v-acceso-denegado.php";
            return false;
        }
        return true;
    }

    //comprueba que la sesion sea la del superadmin; si no, carga acceso denegado
    private function requiereSuperAdmin()
    {
        if (!$this->requiereAdmin() || ($_SESSION['superAdmin'] ?? false) !== true) {
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=listarUsuarios";
            $this->vista = __DIR__ . "/../vista/v-acceso-denegado.php";
            return false;
        }
        return true;
    }
    // instancia el modelo de usuario al crear el controlador.
    public function __construct()
    {
        $this->modelo = new M_Usuario();
    }
    // carga la vista de inicio de sesion del administrador.
    public function mostrarInicioSesionAdmin()
    {
        $this->vista = __DIR__ . "/../vista/v-inicio-sesion-admin.php";
    }

    public function accesoDenegado()
    {
        $this->vista = __DIR__ . "/../vista/v-acceso-denegado.php";
    }
    // carga el formulario para añadir un administrador nuevo (solo superadmin).
    public function mostrarAnadirAdmin()
    {
        if (!$this->requiereSuperAdmin()) {
            return;
        }

        $this->vista = __DIR__ . "/../vista/v-anadir-admin.php";
    }
    // carga la vista de inicio de sesion del jugador.
    public function mostrarInicioSesionJugador()
    {
        $this->vista = __DIR__ . "/../vista/v-inicio-sesion-jugador.php";
    }
    // carga la vista del formulario de registro para jugadores.
    public function mostrarRegistrarJugador()
    {
        $this->vista = __DIR__ . "/../vista/v-registro-jugador.php";
    }
    // carga la vista de informacion sobre nosotros.
    public function mostrarSobreNosotros()
    {
        $this->vista = __DIR__ . "/../vista/v-sobre-nosotros.php";
    }
    // carga la vista de estadisticas e historial.
    public function mostrarEstadisticas()
    {
        $this->vista = __DIR__ . "/../vista/v-estadisticas.php";

        return [
            'ranking' => $this->modelo->obtenerRanking() ?: [],
            //sin sesion de jugador no hay resumen: se muestra el ranking general
            'resumen' => $this->obtenerResumenJugador(),
        ];
    }

    // Devuelve el resumen del jugador conectado (puesto, puntos, salas jugadas y victorias) o null si es invitado.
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
    // carga la pagina de inicio principal.
    public function mostrarHome()
    {
        $this->vista = __DIR__ . "/../vista/v-home.php";
    }
    // carga la vista de configuracion del perfil.
    public function configurarPerfil()
    {
        $this->vista = __DIR__ . "/../vista/v-configurar-perfil.php";
    }
    // carga la pagina de inicio del usuario logueado.
    public function mostrarHomeUsuario()
    {
        $this->vista = __DIR__ . "/../vista/v-home-usuario.php";
    }
    // comprueba las contraseñas, registra un jugador nuevo y guarda sus datos en sesion.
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
                $this->vista = __DIR__ . "/../vista/v-correcto.php";
            } else {
                $_SESSION["error"] = "Error al registrar usuario" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarRegistrarJugador";
                $this->vista = __DIR__ . "/../vista/v-error.php";
            }
        } else {
            $_SESSION["error"] = "Las contraseñas no coinciden";
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarRegistrarJugador";
            $this->vista = __DIR__ . "/../vista/v-error.php";
        }
    }
    // verifica el usuario y la contraseña, comprueba que no sea admin e inicia sesion como jugador.
    public function iniciarSesion()
    {
        $nickname = $_POST["nickname"];
        $password = $_POST["password"];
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
                    $this->vista = __DIR__ . "/../vista/v-correcto.php";
                } else {
                    $_SESSION["error"] = "Error al iniciar sesión" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            } else {
                $_SESSION["error"] = "Error al iniciar sesión" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador";
                $this->vista = __DIR__ . "/../vista/v-error.php";
            }
        } else {
            $_SESSION["error"] = "Error al iniciar sesión" . ($this->modelo->error ? ": " . $this->modelo->error : "");
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador";
            $this->vista = __DIR__ . "/../vista/v-error.php";
        }
    }
    // verifica credenciales y comprueba el permiso de administrador para iniciar sesion en el panel.
    public function iniciarSesionAdmin()
    {
        $nickname = $_POST["nickname"];
        $password = $_POST["password"];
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
                $this->vista = __DIR__ . "/../vista/v-correcto.php";
            } else {
                $_SESSION["error"] = "Error al iniciar sesión" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
                $this->vista = __DIR__ . "/../vista/v-error.php";
            }
        } else {
            $_SESSION["error"] = "Error al iniciar sesión" . ($this->modelo->error ? ": " . $this->modelo->error : "");
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
            $this->vista = __DIR__ . "/../vista/v-error.php";
        }
    }
    // destruye la sesion activa; un admin vuelve al inicio de sesion de admin y un jugador a la vista de despedida.
    public function cerrarSesion()
    {
        $eraAdmin = ($_SESSION['admin'] ?? false) === true;

        session_destroy();
        $_SESSION = [];

        if ($eraAdmin) {
            $this->vista = __DIR__ . "/../vista/v-inicio-sesion-admin.php";
        } else {
            $this->vista = __DIR__ . "/../vista/v-cerrar-sesion.php";
        }
    }
    // carga la vista del listado: los jugadores si es admin normal, los admins normales si es superadmin.
    public function listarUsuarios()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $this->vista = __DIR__ . "/../vista/v-listar-usuarios.php";

        if (($_SESSION['superAdmin'] ?? false) === true) {
            return $this->modelo->listarAdmins();
        }
        return $this->modelo->listarJugadores();
    }
    // borra un usuario segun quien lo pide: el admin normal solo jugadores, el superadmin solo admins normales.
    public function borrarUsuario()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=listarUsuarios";

        if (!isset($_POST['id'])) {
            $_SESSION["error"] = "Error al borrar usuario" . ($this->modelo->error ? ": " . $this->modelo->error : "");
            $this->vista = __DIR__ . "/../vista/v-error.php";
            return;
        }

        $idUsuario = (int) $_POST['id'];
        $rolObjetivo = $this->modelo->obtenerRol($idUsuario);
        $esSuperAdmin = ($_SESSION['superAdmin'] ?? false) === true;
        $permitido = $esSuperAdmin ? $rolObjetivo === 'admin' : $rolObjetivo === 'jugador';

        if ($permitido) {
            $resultado = $this->modelo->borrarUsuario($idUsuario);

            if ($resultado) {
                $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=listarUsuarios";
                $_SESSION["mensaje"] = "Usuario eliminado correctamente";
                $this->vista = __DIR__ . "/../vista/v-correcto.php";
            } else {
                $_SESSION["error"] = "Error al borrar usuario" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                $this->vista = __DIR__ . "/../vista/v-error.php";
            }
        } else {
            $_SESSION["error"] = "No tienes permisos para borrar este usuario";
            $this->vista = __DIR__ . "/../vista/v-acceso-denegado.php";
        }
    }
    // recoge nickname y contraseña del formulario y da de alta un nuevo administrador normal (solo superadmin).
    public function crearAdmin()
    {
        if (!$this->requiereSuperAdmin()) {
            return;
        }

        if (isset($_POST["nickname"]) && isset($_POST["password"])) {
            $nickname = trim($_POST['nickname']);
            $password = trim($_POST['password']);

            if ($nickname != "" && $password != "") {
                $resultado = $this->modelo->crearAdmin($nickname, $password);

                if ($resultado) {
                    $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=listarUsuarios";
                    $_SESSION["mensaje"] = "Admin creado correctamente";
                    $this->vista = __DIR__ . "/../vista/v-correcto.php";
                } else {
                    $_SESSION["error"] = "Error al añadir admin" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=listarUsuarios";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            } else {
                $_SESSION["error"] = "Error al añadir admin" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=listarUsuarios";
                $this->vista = __DIR__ . "/../vista/v-error.php";
            }
        } else {
            $_SESSION["error"] = "Error al añadir admin" . ($this->modelo->error ? ": " . $this->modelo->error : "");
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=listarUsuarios";
            $this->vista = __DIR__ . "/../vista/v-error.php";
        }
    }
    // actualiza el nickname del usuario en la base de datos y en la sesion.
    public function cambiarNombre()
    {
        if (isset($_POST["nickname"]) && isset($_SESSION['id'])) {
            $nickname = trim($_POST['nickname']);
            $idUsuario = $_SESSION['id'];

            if ($nickname != "") {
                $resultado = $this->modelo->cambiarNombre($idUsuario, $nickname);

                if ($resultado) {
                    $_SESSION['nickname'] = $nickname;
                    $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                    $_SESSION["mensaje"] = "Nombre modificado correctamente";
                    $this->vista = __DIR__ . "/../vista/v-correcto.php";
                } else {
                    $_SESSION["error"] = "Error al modificar nombre" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            } else {
                $_SESSION["error"] = "Error al modificar nombre" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                $this->vista = __DIR__ . "/../vista/v-error.php";
            }
        } else {
            $_SESSION["error"] = "Error al modificar nombre" . ($this->modelo->error ? ": " . $this->modelo->error : "");
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
            $this->vista = __DIR__ . "/../vista/v-error.php";
        }
    }
    // verifica la contraseña actual y guarda la nueva en la base de datos.
    public function cambiarContrasena()
    {
        $nickname = $_SESSION["nickname"];
        $idUsuario = $_SESSION['id'];
        $passwordActual = $_POST["passwordActual"];
        $passwordNueva = $_POST["passwordNueva"];

        $usuario = $this->modelo->buscarUsuario($nickname);

        if ($usuario && password_verify($passwordActual, $usuario['password'])) {
            $modelo = new M_Usuario();
            $resultado = $modelo->cambiarContrasena($idUsuario, $passwordNueva);

            if ($resultado) {
                $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                $_SESSION["mensaje"] = "Contraseña modificada correctamente";
                $this->vista = __DIR__ . "/../vista/v-correcto.php";
            } else {
                $_SESSION["error"] = "Error al modificar contraseña" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                $this->vista = __DIR__ . "/../vista/v-error.php";
            }
        } else {
            $_SESSION["error"] = "Error al modificar contraseña" . ($this->modelo->error ? ": " . $this->modelo->error : "");
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
            $this->vista = __DIR__ . "/../vista/v-error.php";
        }
    }
    // valida el tamaño y tipo de imagen, la mueve a la carpeta de perfiles y guarda su ruta.
    public function actualizarFotoPerfil()
    {
        if (isset($_FILES["fotoPerfil"]) && $_FILES["fotoPerfil"]["error"] === UPLOAD_ERR_OK) {
            $foto = $_FILES['fotoPerfil'];

            $tamañoMax = 2 * 1024 * 1024;
            if ($foto['size'] < $tamañoMax) {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mimeType = $finfo->file($foto['tmp_name']);
                $permitidos = [
                    'image/jpeg' => 'jpg',
                    'image/png'  => 'png',
                    'image/webp' => 'webp'
                ];

                if (array_key_exists($mimeType, $permitidos)) {
                    $directorioDestino = 'img/uploads/perfiles/';
                    if (!is_dir($directorioDestino)) {
                        mkdir($directorioDestino, 0755, true);
                    }

                    $extension = $permitidos[$mimeType];
                    $nombreUnico = uniqid('avatar_', true) . '.' . $extension;
                    $rutaFinal = $directorioDestino . $nombreUnico;

                    if (move_uploaded_file($foto['tmp_name'], $rutaFinal)) {
                        $idUsuario = $_SESSION['id'];
                        $resultado = $this->modelo->guardarRutaFoto($idUsuario, $rutaFinal);

                        if ($resultado) {
                            $_SESSION["fotoActual"] = $rutaFinal;
                            $_SESSION["urlDestino"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                            $_SESSION["mensaje"] = "Foto modificada correctamente";
                            $this->vista = __DIR__ . "/../vista/v-correcto.php";
                        } else {
                            $_SESSION["error"] = "Error al modificar foto" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                            $this->vista = __DIR__ . "/../vista/v-error.php";
                        }
                    } else {
                        $_SESSION["error"] = "Error al modificar foto" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                        $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                        $this->vista = __DIR__ . "/../vista/v-error.php";
                    }
                } else {
                    $_SESSION["error"] = "Error al modificar foto" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            } else {
                $_SESSION["error"] = "Error al modificar foto" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
                $this->vista = __DIR__ . "/../vista/v-error.php";
            }
        } else {
            $_SESSION["error"] = "Error al modificar foto" . ($this->modelo->error ? ": " . $this->modelo->error : "");
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=configurarPerfil";
            $this->vista = __DIR__ . "/../vista/v-error.php";
        }
    }
}

