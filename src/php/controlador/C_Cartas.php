<?php

require_once __DIR__ . "/C_AdminBase.php";
require_once __DIR__ . "/../modelo/M_Cartas.php";

class C_Cartas extends C_AdminBase
{
    public $vista;
    private $modelo;

    function __construct()
    {
        $this->modelo = new M_Cartas();
    }

    // guarda la foto subida en la carpeta de imagenes del proyecto y devuelve la ruta tal como la usa la web
    private function subirImagen($archivo, $directorioDestino)
    {
        $tamanoMax = 2 * 1024 * 1024;
        if (($archivo['size'] ?? 0) >= $tamanoMax) {
            return [false, "La imagen supera el tamaño máximo de 2 MB"];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($archivo['tmp_name']);
        $permitidos = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        if (!array_key_exists($mimeType, $permitidos)) {
            return [false, "Formato de imagen no permitido (usa JPG, PNG o WEBP)"];
        }

        // el directorio que llega es la ruta web; para guardar el archivo hace falta la carpeta real
        $carpetaReal = __DIR__ . '/../../' . trim($directorioDestino, '/');
        if (!is_dir($carpetaReal) && !mkdir($carpetaReal, 0755, true)) {
            return [false, "No se ha podido crear el directorio de imágenes"];
        }

        $nombreFoto = uniqid('carta_', true) . '.' . $permitidos[$mimeType];
        if (!move_uploaded_file($archivo['tmp_name'], $carpetaReal . '/' . $nombreFoto)) {
            return [false, "Error al guardar la foto"];
        }

        return [true, trim($directorioDestino, '/') . '/' . $nombreFoto];
    }

    private function errorInicio($mensaje)
    {
        $_SESSION["error"] = $mensaje;
        $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
        $this->vista = __DIR__ . "/../vista/v_error.php";
    }

    function inicio()
    {
        $datos = $this->modelo->listarCategorias();
        $this->vista = __DIR__ . "/../vista/v_inicio.php";
        return $datos;
    }

    function v_guardarCategoria()
    {
        $this->vista = __DIR__ . "/../vista/v_guardarCategoria.php";
    }

    function v_listarCartas()
    {
        $this->vista = __DIR__ . "/../vista/v_listarCartas.php";
    }

    function v_listarCartasOpuestas()
    {
        $this->vista = __DIR__ . "/../vista/v_listarCartasOpuestas.php";
    }

    function guardarCategoria()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $categoria = trim($_POST['categoria'] ?? '');
        if ($categoria === "") {
            $this->errorInicio("No se ha introducido ningún dato");
            return;
        }

        if ($this->modelo->guardarCategoria($categoria)) {
            $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
            $_SESSION["mensaje"] = "Categoría añadida correctamente";
            $this->vista = __DIR__ . "/../vista/v_correcto.php";
        } else {
            $this->errorInicio("Ha habido un error al añadir la categoría" . ($this->modelo->error ? ": " . $this->modelo->error : ""));
        }
    }

    function listarCategorias()
    {
        $this->vista = __DIR__ . "/../vista/v_guardarCartas.php";
        return $this->modelo->listarCategorias();
    }

    function v_editarCategoria()
    {
        $idCategoria = trim($_GET['id'] ?? '');
        if ($idCategoria === "") {
            $this->errorInicio("No se ha introducido ningún dato");
            return;
        }

        $this->vista = __DIR__ . "/../vista/v_editarCategoria.php";
        return $this->modelo->obtenerCategoria($idCategoria);
    }

    function editarCategoria()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        if (!isset($_POST['idCategoria'], $_POST['categoria'])) {
            $this->errorInicio("Hay algún campo vacío que provoca error");
            return;
        }

        $idCategoria = trim($_POST['idCategoria']);
        $categoria = trim($_POST['categoria']);
        if ($idCategoria === "" || $categoria === "") {
            $this->errorInicio("No se ha introducido ningún dato");
            return;
        }

        if ($this->modelo->modificarCategoria($idCategoria, $categoria)) {
            $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
            $_SESSION["mensaje"] = "Categoría modificada correctamente";
            $this->vista = __DIR__ . "/../vista/v_correcto.php";
        } else {
            $this->errorInicio("Ha habido un error al modificar la categoría" . ($this->modelo->error ? ": " . $this->modelo->error : ""));
        }
    }

    function borrarCategoria()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $idCategoria = trim($_POST['id'] ?? '');
        if ($idCategoria === "") {
            $this->errorInicio("No se ha introducido ningún dato");
            return;
        }

        if ($this->modelo->borrarCategoria($idCategoria)) {
            $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
            $_SESSION["mensaje"] = "Categoría borrada correctamente";
            $this->vista = __DIR__ . "/../vista/v_correcto.php";
        } else {
            $this->errorInicio("Ha habido un error al borrar la categoría" . ($this->modelo->error ? ": " . $this->modelo->error : ""));
        }
    }

    function guardarCartas()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        if (!isset($_POST['categoria'], $_POST['nombre'], $_POST['mensaje'], $_FILES["foto"]) || $_FILES["foto"]["error"] !== UPLOAD_ERR_OK) {
            $this->errorInicio("Hay algún campo vacío que provoca error");
            return;
        }

        $idCategoria = trim($_POST['categoria']);
        $nombreCarta = trim($_POST['nombre']);
        $mensajeCarta = trim($_POST['mensaje']);
        if ($idCategoria === "" || $nombreCarta === "" || $mensajeCarta === "") {
            $this->errorInicio("No se ha introducido ningún dato");
            return;
        }

        [$okSubida, $resultadoSubida] = $this->subirImagen($_FILES['foto'], 'img/uploads/cartas/');
        if (!$okSubida) {
            $this->errorInicio($resultadoSubida);
            return;
        }

        if ($this->modelo->guardarCartas($idCategoria, $nombreCarta, $mensajeCarta, $resultadoSubida)) {
            $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
            $_SESSION["mensaje"] = "Carta añadida correctamente";
            $this->vista = __DIR__ . "/../vista/v_correcto.php";
        } else {
            $this->errorInicio("Ha habido un error al añadir la carta" . ($this->modelo->error ? ": " . $this->modelo->error : ""));
        }
    }

    function listarCartas()
    {
        $this->vista = __DIR__ . "/../vista/v_guardarCartasOpuestas.php";
        return $this->modelo->listarCartas();
    }

    function guardarCartasOpuestas()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        if (!isset($_POST['carta'], $_POST['nombre'], $_POST['mensaje'], $_FILES["foto"]) || $_FILES["foto"]["error"] !== UPLOAD_ERR_OK) {
            $this->errorInicio("Hay algún campo vacío que provoca error");
            return;
        }

        $idCarta = trim($_POST['carta']);
        $nombreCarta = trim($_POST['nombre']);
        $mensajeCarta = trim($_POST['mensaje']);
        if ($idCarta === "" || $nombreCarta === "" || $mensajeCarta === "") {
            $this->errorInicio("No se ha introducido ningún dato");
            return;
        }

        // cada carta tiene como maximo una carta opuesta
        if ($this->modelo->listarCartasOpuestas($idCarta)) {
            $this->errorInicio("Esa carta ya tiene una carta opuesta: edítala o bórrala antes de crear otra");
            return;
        }

        [$okSubida, $resultadoSubida] = $this->subirImagen($_FILES['foto'], 'img/uploads/cartasOpuestas/');
        if (!$okSubida) {
            $this->errorInicio($resultadoSubida);
            return;
        }

        if ($this->modelo->guardarCartasOpuestas($idCarta, $nombreCarta, $mensajeCarta, $resultadoSubida)) {
            $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
            $_SESSION["mensaje"] = "Carta añadida correctamente";
            $this->vista = __DIR__ . "/../vista/v_correcto.php";
        } else {
            $this->errorInicio("Ha habido un error al añadir la carta" . ($this->modelo->error ? ": " . $this->modelo->error : ""));
        }
    }

    function verCartasCategoria()
    {
        $idCategoria = trim($_GET['id'] ?? '');
        if ($idCategoria === "") {
            $this->errorInicio("No se ha introducido ningún dato");
            return;
        }

        $this->vista = __DIR__ . "/../vista/v_listarCartas.php";
        return $this->modelo->listarCartasCategoria($idCategoria);
    }

    function v_editarCarta()
    {
        $idCarta = trim($_GET['id'] ?? '');
        if ($idCarta === "") {
            $this->errorInicio("No se ha introducido ningún dato");
            return;
        }

        $this->vista = __DIR__ . "/../vista/v_editarCarta.php";
        return $this->modelo->obtenerCarta($idCarta);
    }

    function editarCarta()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        if (!isset($_POST['idCarta'], $_POST['idCategoria'], $_POST['nombre'], $_POST['mensaje'], $_POST['fotoActual'])) {
            $this->errorInicio("Hay algún campo vacío que provoca error");
            return;
        }

        $idCarta = trim($_POST['idCarta']);
        $idCategoria = trim($_POST['idCategoria']);
        $nombreCarta = trim($_POST['nombre']);
        $mensajeCarta = trim($_POST['mensaje']);
        $fotoCarta = trim($_POST['fotoActual']);
        if ($idCarta === "" || $idCategoria === "" || $nombreCarta === "" || $mensajeCarta === "" || $fotoCarta === "") {
            $this->errorInicio("No se ha introducido ningún dato");
            return;
        }

        if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] === UPLOAD_ERR_OK) {
            [$okSubida, $resultadoSubida] = $this->subirImagen($_FILES['foto'], 'img/uploads/cartas/');
            if (!$okSubida) {
                $this->errorInicio($resultadoSubida);
                return;
            }
            $fotoCarta = $resultadoSubida;
        }

        if ($this->modelo->modificarCarta($idCarta, $nombreCarta, $mensajeCarta, $fotoCarta)) {
            $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
            $_SESSION["mensaje"] = "Carta modificada correctamente";
            $this->vista = __DIR__ . "/../vista/v_correcto.php";
        } else {
            $this->errorInicio("Ha habido un error al modificar la carta" . ($this->modelo->error ? ": " . $this->modelo->error : ""));
        }
    }

    function borrarCarta()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $idCarta = trim($_POST['id'] ?? '');
        if ($idCarta === "") {
            $this->errorInicio("No se ha introducido ningún dato");
            return;
        }

        if ($this->modelo->borrarCarta($idCarta)) {
            $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
            $_SESSION["mensaje"] = "Carta borrada correctamente";
            $this->vista = __DIR__ . "/../vista/v_correcto.php";
        } else {
            $this->errorInicio("Error al borrar carta" . ($this->modelo->error ? ": " . $this->modelo->error : ""));
        }
    }

    function verCartasOpuestas()
    {
        $idCarta = trim($_GET['id'] ?? '');
        if ($idCarta === "") {
            $this->errorInicio("No se ha introducido ningún dato");
            return;
        }

        $this->vista = __DIR__ . "/../vista/v_listarCartasOpuestas.php";
        return $this->modelo->listarCartasOpuestas($idCarta);
    }

    function v_editarCartaOpuesta()
    {
        $idCartaOpuesta = trim($_GET['id'] ?? '');
        if ($idCartaOpuesta === "") {
            $this->errorInicio("No se ha introducido ningún dato");
            return;
        }

        $this->vista = __DIR__ . "/../vista/v_editarCartaOpuesta.php";
        return $this->modelo->obtenerCartaOpuesta($idCartaOpuesta);
    }

    function editarCartaOpuesta()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        if (!isset($_POST['idCartaOpuesta'], $_POST['idCarta'], $_POST['nombre'], $_POST['mensaje'], $_POST['fotoActual'])) {
            $this->errorInicio("Hay algún campo vacío que provoca error");
            return;
        }

        $idCartaOpuesta = trim($_POST['idCartaOpuesta']);
        $idCarta = trim($_POST['idCarta']);
        $nombreCarta = trim($_POST['nombre']);
        $mensajeCarta = trim($_POST['mensaje']);
        $fotoCarta = trim($_POST['fotoActual']);
        if ($idCartaOpuesta === "" || $idCarta === "" || $nombreCarta === "" || $mensajeCarta === "" || $fotoCarta === "") {
            $this->errorInicio("No se ha introducido ningún dato");
            return;
        }

        if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] === UPLOAD_ERR_OK) {
            [$okSubida, $resultadoSubida] = $this->subirImagen($_FILES['foto'], 'img/uploads/cartas/');
            if (!$okSubida) {
                $this->errorInicio($resultadoSubida);
                return;
            }
            $fotoCarta = $resultadoSubida;
        }

        if ($this->modelo->modificarCartaOpuesta($idCartaOpuesta, $nombreCarta, $mensajeCarta, $fotoCarta)) {
            $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
            $_SESSION["mensaje"] = "Carta modificada correctamente";
            $this->vista = __DIR__ . "/../vista/v_correcto.php";
        } else {
            $this->errorInicio("Ha habido un error al modificar la carta" . ($this->modelo->error ? ": " . $this->modelo->error : ""));
        }
    }

    function borrarCartaOpuesta()
    {
        if (!$this->requiereAdmin()) {
            return;
        }

        $idCartaOpuesta = trim($_POST['id'] ?? '');
        if ($idCartaOpuesta === "") {
            $this->errorInicio("No se ha introducido ningún dato");
            return;
        }

        if ($this->modelo->borrarCartaOpuesta($idCartaOpuesta)) {
            $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
            $_SESSION["mensaje"] = "Carta opuesta borrada correctamente";
            $this->vista = __DIR__ . "/../vista/v_correcto.php";
        } else {
            $this->errorInicio("Error al borrar carta opuesta" . ($this->modelo->error ? ": " . $this->modelo->error : ""));
        }
    }

    function apiConfiguracion()
    {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');
        try {
            $categorias = $this->modelo->listarCategorias();
            $dificultades = $this->modelo->listarDificultades();

            echo json_encode([
                'categorias'   => $categorias === false ? [] : $categorias,
                'dificultades' => $dificultades === false ? [] : $dificultades,
            ], JSON_UNESCAPED_UNICODE);
            exit;
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
            exit;
        }
    }

    function apiCartasCategoria()
    {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');
        try {
            $categoria = isset($_POST['idCategoria']) ? (int) $_POST['idCategoria'] : 0;
            if ($categoria <= 0) {
                throw new Exception("No se ha recibido una categoria valida");
            }

            echo json_encode($this->modelo->cartasCategoria($categoria));
            exit;
        } catch (Throwable $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
            exit;
        }
    }
}