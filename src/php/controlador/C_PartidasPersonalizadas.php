<?php

    require_once __DIR__ . "/../modelo/M_Sala.php";

class C_PartidasPersonalizadas
{
    private $modelo;
    public $vista;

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

    //comprueba que la sesion sea de un administrador; si no, carga acceso denegado
    private function requiereAdmin()
    {
        if ($this->idAdminSesion() <= 0) {
            $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
            $this->vista = __DIR__ . "/../vista/v_accesoDenegado.php";
            return false;
        }
        return true;
    }

    //lista las partidas personalizadas del admin conectado
    public function mostrarListarPartidasPersonalizadas()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $this->vista = __DIR__ . "/../vista/v_listarPartidasPersonalizadas.php";
        $partidas = $this->modelo->listarPartidasPorAdmin($this->idAdminSesion());

        return ['partidas' => $partidas ?: []];
    }

    //formulario para crear una partida: nombre, descripcion, categoria y dificultad
    public function mostrarCrearPartida()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $this->vista = __DIR__ . "/../vista/v_crearPartida.php";

        return [
            'categorias' => $this->modelo->listarCategorias() ?: [],
            'dificultades' => $this->modelo->listarDificultades() ?: [],
        ];
    }

    //muestra las cartas de la categoria elegida para elegir las que llevara la partida
    public function seleccionarCartas()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $idCategoria = (int) ($_POST['idCategoria'] ?? 0);
        $idDificultad = (int) ($_POST['idDificultad'] ?? 0);

        if ($nombre === '' || $idCategoria <= 0 || $idDificultad <= 0) {
            $_SESSION["error"] = "Debes escribir un nombre y elegir una categoría y una dificultad";
            $_SESSION["urlVolver"] = "index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarCrearPartida";
            $this->vista = __DIR__ . "/../vista/v_error.php";
            return;
        }

        $dificultad = $this->modelo->obtenerDificultad($idDificultad);
        $cartas = $this->modelo->listarCartasPorCategoria($idCategoria);
        $parejas = $dificultad ? (int) floor(((int) $dificultad['Cuadricula']) / 2) : 0;

        if (!$dificultad || !$cartas || count($cartas) < $parejas) {
            $_SESSION["error"] = "La categoría elegida no tiene cartas suficientes para esta dificultad";
            $_SESSION["urlVolver"] = "index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarCrearPartida";
            $this->vista = __DIR__ . "/../vista/v_error.php";
            return;
        }

        $this->vista = __DIR__ . "/../vista/v_seleccionarCartas.php";

        return [
            'nombre' => $nombre,
            'descripcion' => $descripcion !== '' ? $descripcion : 'sin descripcion',
            'idCategoria' => $idCategoria,
            'idDificultad' => $idDificultad,
            'parejas' => $parejas,
            'cartas' => $cartas,
        ];
    }

    //guarda la partida con las cartas elegidas, comprobando que son de la categoria y en el numero exacto
    public function guardarPartida()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $_SESSION["urlVolver"] = "index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarCrearPartida";

        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $idCategoria = (int) ($_POST['idCategoria'] ?? 0);
        $idDificultad = (int) ($_POST['idDificultad'] ?? 0);
        $cartasElegidas = isset($_POST['cartas']) && is_array($_POST['cartas']) ? array_map('intval', $_POST['cartas']) : [];

        $dificultad = $this->modelo->obtenerDificultad($idDificultad);
        $cartasCategoria = $this->modelo->listarCartasPorCategoria($idCategoria);
        $idsValidos = $cartasCategoria ? array_map(fn ($f) => (int) $f['idCarta'], $cartasCategoria) : [];
        $parejas = $dificultad ? (int) floor(((int) $dificultad['Cuadricula']) / 2) : 0;

        $validas = count(array_unique($cartasElegidas)) === count($cartasElegidas)
            && array_diff($cartasElegidas, $idsValidos) === [];

        if ($nombre === '' || $parejas <= 0 || count($cartasElegidas) !== $parejas || !$validas) {
            $_SESSION["error"] = "Debes elegir exactamente $parejas cartas de la categoría";
            $this->vista = __DIR__ . "/../vista/v_error.php";
            return;
        }

        $idPartida = $this->modelo->guardarPartida(
            $this->idAdminSesion(),
            $nombre,
            $descripcion !== '' ? $descripcion : 'sin descripcion',
            $idCategoria,
            $idDificultad,
            $cartasElegidas
        );

        if ($idPartida) {
            $_SESSION["urlDestino"] = "index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarListarPartidasPersonalizadas";
            $_SESSION["mensaje"] = "Partida personalizada creada correctamente";
            $this->vista = __DIR__ . "/../vista/v_correcto.php";
        } else {
            $_SESSION["error"] = "Error al guardar la partida" . ($this->modelo->error ? ": " . $this->modelo->error : "");
            $this->vista = __DIR__ . "/../vista/v_error.php";
        }
    }

    //borra una partida del admin a partir del id recibido por post
    public function borrarPartida()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $_SESSION["urlVolver"] = "index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarListarPartidasPersonalizadas";
        $idPartida = (int) ($_POST['idPartida'] ?? 0);

        if ($idPartida > 0 && $this->modelo->borrarPartida($idPartida, $this->idAdminSesion())) {
            $_SESSION["urlDestino"] = "index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarListarPartidasPersonalizadas";
            $_SESSION["mensaje"] = "Partida eliminada correctamente";
            $this->vista = __DIR__ . "/../vista/v_correcto.php";
        } else {
            $_SESSION["error"] = "Error al borrar la partida";
            $this->vista = __DIR__ . "/../vista/v_error.php";
        }
    }
}
