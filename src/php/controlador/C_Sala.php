<?php

    require_once __DIR__ . "/../modelo/M_Sala.php";
    require_once __DIR__ . "/../modelo/M_Cartas.php";

    class C_Sala {

        private $modeloSala;
        private $modeloCartas;
        public $vista;

        function __construct() {
            $this->modeloSala = new M_Sala();
            $this->modeloCartas = new M_Cartas();
        }


        function mostrarCrearSala() {

            // LE ASIGNO LA VISTA AL ATRIBUTO DE LA CLASE  

            $this->vista = __DIR__ . "/../vista/v_crearSala.php";
            $dificultades = $this->modeloSala->listarDificultades();
            $categorias = $this->modeloCartas->listarCategorias();

            return [
                'dificultades' => $dificultades,
                'categorias' => $categorias
            ];
        }

        public function seleccionarCartas() {
            if (!isset($_POST['idDificultad']) || !isset($_POST['idCategoria']) || empty($_POST['idDificultad']) || empty($_POST['idCategoria'])) {
                echo "Debes seleccionar una dificultad y una categoría.";
                return;
            }

            $idDificultad = (int)$_POST['idDificultad'];
            $idCategoria = (int)$_POST['idCategoria'];

            $maxCartas = 4; 
            if ($idDificultad === 2) {
                $maxCartas = 6;
            } elseif ($idDificultad === 3) {
                $maxCartas = 8;
            }

            $cartas = $this->modeloSala->listarCartasPorCategoria($idCategoria);

            if ($cartas === false) {
                echo "Error al cargar las cartas: " . $this->modeloSala->error;
                return;
            }

            $this->vista = __DIR__ . "/../vista/v_seleccionarCartas.php";

            return [
                'idDificultad' => $idDificultad,
                'idCategoria' => $idCategoria,
                'maxCartas' => $maxCartas,
                'cartas' => $cartas
            ];
        }

        public function guardarSala() {
            
            if (!isset($_POST['idDificultad']) || !isset($_POST['idCategoria']) || !isset($_POST['cartas']) || empty($_POST['cartas'])) {
                echo "Debes seleccionar las cartas para poder crear la sala.";
                echo "<br><a href='index.php?controlador=C_Sala&metodo=mostrarCrearSala'>Volver</a>";
                return;
            }

            $idDificultad = (int)$_POST['idDificultad'];
            $idCategoria = (int)$_POST['idCategoria'];
            $cartasSeleccionadas = $_POST['cartas'];

            $maxCartas = 4;
            if ($idDificultad === 2) {
                $maxCartas = 6;
            } elseif ($idDificultad === 3) {
                $maxCartas = 8;
            }

            if (count($cartasSeleccionadas) !== $maxCartas) {
                echo "Para esta dificultad debes seleccionar exactamente " . $maxCartas . " cartas.";
                echo "<br><a href='index.php?controlador=C_Sala&metodo=mostrarCrearSala'>Volver</a>";
                return;
            }

            $idAdmin = isset($_SESSION['idUsuario']) ? (int)$_SESSION['idUsuario'] : 1;
            $codigo = strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
            $idSala = $this->modeloSala->guardarSala($codigo, $idAdmin, $idDificultad, $idCategoria, $cartasSeleccionadas);

            if ($idSala) {
                header("Location: index.php?controlador=C_Sala&metodo=mostrarLobby&idSala=" . $idSala);
                exit();
            } else {
                echo "Error al guardar la sala: " . $this->modeloSala->error;
            }
        }

    
    }
?>