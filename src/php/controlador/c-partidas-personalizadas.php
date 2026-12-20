<?php

    require_once __DIR__ . "/../modelo/m-sala.php";

class C_PartidasPersonalizadas
{
    private $modelo;
    public $vista;

    /**
     * __construct.
     * @return void
     */
    public function __construct()
    {
        $this->modelo = new M_Sala();
    }

    //id del admin conectado, o 0 si no hay sesion de admin
    private function idAdminSesion()
    {
        if (($_SESSION['admin'] ?? false) !== true) {
            return 0;
        }
        return (int) ($_SESSION['id'] ?? 0);
    }

    //el superadmin ve, edita y reasigna todas las partidas, pero no crea ni se asigna ninguna
    private function esSuperAdminSesion()
    {
        return $this->idAdminSesion() > 0 && ($_SESSION['superAdmin'] ?? false) === true;
    }

    //comprueba que la sesion sea de un administrador; si no, carga acceso denegado
    private function requiereAdmin()
    {
        if ($this->idAdminSesion() <= 0) {
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
            $this->vista = __DIR__ . "/../vista/v-acceso-denegado.php";
            return false;
        }
        return true;
    }

    //carga la vista de error con un mensaje y la vuelta al listado de partidas
    private function error($mensaje, $urlVolver = null)
    {
        $_SESSION["error"] = $mensaje;
        $_SESSION["urlVolver"] = $urlVolver ?? "index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarListarPartidasPersonalizadas";
        $this->vista = __DIR__ . "/../vista/v-error.php";
    }
    /**
     * lista las partidas del admin conectado; el superadmin ve las de todos los administradores.
     * @return array
     */
    public function mostrarListarPartidasPersonalizadas()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $this->vista = __DIR__ . "/../vista/v-listar-partidas-personalizadas.php";

        return [
            'esSuperAdmin' => $this->esSuperAdminSesion(),
            'partidas' => $this->modelo->listarPartidasPorAdmin($this->idAdminSesion(), $this->esSuperAdminSesion()) ?: [],
        ];
    }
    /**
     * formulario para crear una partida; solo los administradores normales pueden crear.
     * @return array
     */
    public function mostrarCrearPartida()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        if ($this->esSuperAdminSesion()) {
            $this->error("Solo los administradores pueden crear partidas; el superadmin puede editar las existentes");
            return;
        }

        $this->vista = __DIR__ . "/../vista/v-crear-partida.php";

        return [
            'categorias' => $this->modelo->listarCategorias() ?: [],
            'dificultades' => $this->modelo->listarDificultades() ?: [],
        ];
    }
    /**
     * formulario para editar una partida propia (o cualquiera si es superadmin, que ademas puede cambiar su dueño).
     * @return array
     */
    public function mostrarEditarPartida()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $idPartida = (int) ($_GET['idPartida'] ?? 0);
        $esSuperAdmin = $this->esSuperAdminSesion();
        $partida = $idPartida > 0 ? $this->modelo->obtenerPartidaDeAdmin($idPartida, $this->idAdminSesion(), $esSuperAdmin) : false;

        if (!$partida) {
            $this->error("La partida no existe o no pertenece a este administrador");
            return;
        }

        $this->vista = __DIR__ . "/../vista/v-editar-partida.php";

        return [
            'partida' => $partida,
            'esSuperAdmin' => $esSuperAdmin,
            'admins' => $esSuperAdmin ? ($this->modelo->listarAdminsNormales() ?: []) : [],
            'categorias' => $this->modelo->listarCategorias() ?: [],
            'dificultades' => $this->modelo->listarDificultades() ?: [],
        ];
    }
    /**
     * muestra las cartas de la categoria elegida para elegir las que llevara la partida (nueva o editada).
     * @return array
     */
    public function seleccionarCartas()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $esSuperAdmin = $this->esSuperAdminSesion();
        $idPartida = (int) ($_POST['idPartida'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $idCategoria = (int) ($_POST['idCategoria'] ?? 0);
        $idDificultad = (int) ($_POST['idDificultad'] ?? 0);

        //una partida nueva solo la crea un administrador normal
        if ($idPartida <= 0 && $esSuperAdmin) {
            $this->error("Solo los administradores pueden crear partidas; el superadmin puede editar las existentes");
            return;
        }

        $urlVolver = $idPartida > 0
            ? "index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarEditarPartida&idPartida=$idPartida"
            : "index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarCrearPartida";

        //dueño elegido por el superadmin (0 si no cambia); nunca puede asignarse una partida a si mismo
        $idAdminNuevo = 0;
        if ($idPartida > 0 && $esSuperAdmin) {
            $idAdminNuevo = (int) ($_POST['idAdmin'] ?? 0);
            if ($idAdminNuevo === $this->idAdminSesion()) {
                $this->error("El superadmin no puede asignarse una partida a sí mismo", $urlVolver);
                return;
            }
            $adminsValidos = array_map(fn ($a) => (int) $a['id_admin'], $this->modelo->listarAdminsNormales() ?: []);
            if ($idAdminNuevo > 0 && !in_array($idAdminNuevo, $adminsValidos, true)) {
                $this->error("El administrador elegido no existe o no es un administrador normal", $urlVolver);
                return;
            }
        }

        if ($nombre === '' || $idCategoria <= 0 || $idDificultad <= 0) {
            $this->error("Debes escribir un nombre y elegir una categoría y una dificultad", $urlVolver);
            return;
        }

        $dificultad = $this->modelo->obtenerDificultad($idDificultad);
        $cartas = $this->modelo->listarCartasPorCategoria($idCategoria);
        $parejas = $dificultad ? (int) floor(((int) $dificultad['cuadricula']) / 2) : 0;

        if (!$dificultad || !$cartas || count($cartas) < $parejas) {
            $this->error("La categoría elegida no tiene cartas suficientes para esta dificultad", $urlVolver);
            return;
        }

        $this->vista = __DIR__ . "/../vista/v-seleccionar-cartas.php";

        return [
            'idPartida' => $idPartida,
            'idAdminNuevo' => $idAdminNuevo,
            'nombre' => $nombre,
            'descripcion' => $descripcion !== '' ? $descripcion : 'sin descripcion',
            'idCategoria' => $idCategoria,
            'idDificultad' => $idDificultad,
            'parejas' => $parejas,
            'cartas' => $cartas,
        ];
    }

    //guarda la partida con las cartas elegidas, comprobando que son de la categoria y en el numero exacto;
    /**
     * con idPartida modifica una existente (propia, o cualquiera para el superadmin).
     * @return void
     */
    public function guardarPartida()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $esSuperAdmin = $this->esSuperAdminSesion();
        $idPartida = (int) ($_POST['idPartida'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $idCategoria = (int) ($_POST['idCategoria'] ?? 0);
        $idDificultad = (int) ($_POST['idDificultad'] ?? 0);
        $cartasElegidas = isset($_POST['cartas']) && is_array($_POST['cartas']) ? array_map('intval', $_POST['cartas']) : [];

        $urlVolver = $idPartida > 0
            ? "index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarEditarPartida&idPartida=$idPartida"
            : "index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarCrearPartida";

        if ($idPartida > 0) {
            $partida = $this->modelo->obtenerPartidaDeAdmin($idPartida, $this->idAdminSesion(), $esSuperAdmin);
            if (!$partida) {
                $this->error("La partida no existe o no pertenece a este administrador");
                return;
            }
        } elseif ($esSuperAdmin) {
            $this->error("Solo los administradores pueden crear partidas; el superadmin puede editar las existentes");
            return;
        }

        //el dueño solo lo cambia el superadmin, y nunca a si mismo
        $idAdminNuevo = 0;
        if ($idPartida > 0 && $esSuperAdmin) {
            $idAdminNuevo = (int) ($_POST['idAdmin'] ?? 0);
            if ($idAdminNuevo === $this->idAdminSesion()) {
                $this->error("El superadmin no puede asignarse una partida a sí mismo", $urlVolver);
                return;
            }
            $adminsValidos = array_map(fn ($a) => (int) $a['id_admin'], $this->modelo->listarAdminsNormales() ?: []);
            if ($idAdminNuevo > 0 && !in_array($idAdminNuevo, $adminsValidos, true)) {
                $this->error("El administrador elegido no existe o no es un administrador normal", $urlVolver);
                return;
            }
        }

        $dificultad = $this->modelo->obtenerDificultad($idDificultad);
        $cartasCategoria = $this->modelo->listarCartasPorCategoria($idCategoria);
        $idsValidos = $cartasCategoria ? array_map(fn ($f) => (int) $f['id_carta'], $cartasCategoria) : [];
        $parejas = $dificultad ? (int) floor(((int) $dificultad['cuadricula']) / 2) : 0;

        $validas = count(array_unique($cartasElegidas)) === count($cartasElegidas)
            && array_diff($cartasElegidas, $idsValidos) === [];

        if ($nombre === '' || $parejas <= 0 || count($cartasElegidas) !== $parejas || !$validas) {
            $this->error("Debes elegir exactamente $parejas cartas de la categoría", $urlVolver);
            return;
        }

        $descripcion = $descripcion !== '' ? $descripcion : 'sin descripcion';
        $listado = "index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarListarPartidasPersonalizadas";

        if ($idPartida > 0) {
            $ok = $this->modelo->modificarPartida($idPartida, $nombre, $descripcion, $idCategoria, $idDificultad, $cartasElegidas, $idAdminNuevo);
            $mensaje = "Partida personalizada modificada correctamente";
            $mensajeError = "Error al modificar la partida";
        } else {
            $ok = $this->modelo->guardarPartida($this->idAdminSesion(), $nombre, $descripcion, $idCategoria, $idDificultad, $cartasElegidas);
            $mensaje = "Partida personalizada creada correctamente";
            $mensajeError = "Error al guardar la partida";
        }

        if ($ok) {
            $_SESSION["urlDestino"] = $listado;
            $_SESSION["mensaje"] = $mensaje;
            $this->vista = __DIR__ . "/../vista/v-correcto.php";
        } else {
            $this->error($mensajeError . ($this->modelo->error ? ": " . $this->modelo->error : ""), $urlVolver);
        }
    }
    /**
     * borra una partida propia, o cualquiera si es superadmin.
     * @return void
     */
    public function borrarPartida()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $_SESSION["urlVolver"] = "index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarListarPartidasPersonalizadas";
        $idPartida = (int) ($_POST['idPartida'] ?? 0);

        if ($idPartida > 0 && $this->modelo->borrarPartida($idPartida, $this->idAdminSesion(), $this->esSuperAdminSesion())) {
            $_SESSION["urlDestino"] = "index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarListarPartidasPersonalizadas";
            $_SESSION["mensaje"] = "Partida eliminada correctamente";
            $this->vista = __DIR__ . "/../vista/v-correcto.php";
        } else {
            $this->error("Error al borrar la partida");
        }
    }
}
