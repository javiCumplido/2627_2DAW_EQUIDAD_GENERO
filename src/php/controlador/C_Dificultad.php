<?php
    require_once __DIR__ . "/../modelo/M_Dificultad.php";

    class C_Dificultad
    {
        public $vista;
        private $modelo;

        function __construct()
        {
            $this->modelo = new M_Dificultad();
        }

        //obtiene todas las dificultades de la base de datos y carga la vista del listado
        function listarDificultades()
        {
            $this->vista = __DIR__ . "/../vista/v-listar-dificultades.php";

            $datos = $this->modelo->obtenerDificultades();

            return $datos;
        }

        //busca una dificultad por su id y abre el formulario para editarla
        function v_modificarDificultad()
        {
            if (isset($_GET['id'])) {
                $idDificultad = $_GET['id'];
                if ($idDificultad != "") {
                    $this->vista = __DIR__ . "/../vista/v-modificar-dificultad.php";

                    $datos = $this->modelo->obtenerDificultad($idDificultad);

                    return $datos;
                } else {
                    $_SESSION["error"] = "No se ha introducido ningún dato";
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Dificultad&metodo=listarDificultades";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            }
        }    
        
        //recoge la cuadricula y el tiempo del formulario y actualiza la dificultad
        function modificarDificultad()
        {
            if (isset($_POST['idDificultad']) && isset($_POST['cuadricula']) && isset($_POST['tiempo'])) {
                $idDificultad = trim($_POST['idDificultad']);
                $cuadricula = trim($_POST['cuadricula']);
                $tiempo = trim($_POST['tiempo']);

                if ($idDificultad != "" && $cuadricula != "" && $tiempo != "") {
                    $resultado = $this->modelo->modificarDificultad($idDificultad, $cuadricula, $tiempo);

                    if ($resultado) {
                        $_SESSION["urlDestino"] = "index.php?controlador=C_Dificultad&metodo=listarDificultades";
                        $_SESSION["mensaje"] = "Dificultad modificada correctamente";
                        $this->vista = __DIR__ . "/../vista/v-correcto.php";
                    } else {
                        $_SESSION["error"] = "Error al modificar dificultad" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                        $_SESSION["urlVolver"] = "index.php?controlador=C_Dificultad&metodo=listarDificultades";
                        $this->vista = __DIR__ . "/../vista/v-error.php";
                    }
                } else {
                    $_SESSION["error"] = "Error al modificar dificultad" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Dificultad&metodo=listarDificultades";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            } else {
                $_SESSION["error"] = "Error al modificar dificultad" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                $_SESSION["urlVolver"] = "index.php?controlador=C_Dificultad&metodo=listarDificultades";
                $this->vista = __DIR__ . "/../vista/v-error.php";
            }
        }
    }
?>