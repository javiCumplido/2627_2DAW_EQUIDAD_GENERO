<?php

    require_once __DIR__ . "/../modelo/M_Cartas.php";

    class C_Cartas
    {
        public $vista;
        private $modelo;

        function __construct()
        {
            $this->modelo = new M_Cartas();
        }


        //carga las categorias en la pantalla de inicio del administrador
        function inicio()
        {
            $datos = $this->modelo->listarCategorias();

            $this->vista = __DIR__ . "/../vista/v_inicio.php";
            return $datos;
        }

        //abre la vista del formulario para crear una categoria
        function v_guardarCategoria()
        {
            $this->vista = __DIR__ . "/../vista/v_guardarCategoria.php";
        }

        //carga la vista del listado de cartas
        function v_listarCartas()
        {
            $this->vista = __DIR__ . "/../vista/v_listarCartas.php";
        }

        //carga la vista del listado de cartas opuestas
        function v_listarCartasOpuestas()
        {
            $this->vista = __DIR__ . "/../vista/v_listarCartasOpuestas.php";
        }

        //recibe el nombre del formulario y guarda la categoria nueva
        function guardarCategoria()
        {
            if (isset($_POST['categoria'])) {
                $categoria = trim($_POST['categoria']);

                if ($categoria != "") {
                    $resultado = $this->modelo->guardarCategoria($categoria);

                    if ($resultado) {
                        echo "Categoria añadida correctamente";
                        echo "<br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=listarCategorias'>Siguiente</a>";
                    } else {
                        echo "<br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    }
                } else {
                    echo "No se ha introducido ningun dato";
                    echo "<br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }
            }
        }

        //obtiene todas las categorias y las manda al formulario de añadir cartas
        function listarCategorias()
        {
            $this->vista = __DIR__ . "/../vista/v_guardarCartas.php";
            $datos = $this->modelo->listarCategorias();

            return $datos;
        }

        //busca una categoria por su id y carga el formulario para editarla
        function v_editarCategoria()
        {
            if (isset($_GET['id'])) {
                $idCategoria = $_GET['id'];

                if ($idCategoria != "") {
                    $this->vista = __DIR__ . "/../vista/v_editarCategoria.php";
                    $datos = $this->modelo->obtenerCategoria($idCategoria);

                    return $datos;
                } else {
                    echo "No se ha introducido ningun dato";
                    echo "<br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }
            }
        }

        //actualiza el nombre de la categoria en la base de datos
        function editarCategoria()
        {
            if (isset($_POST['idCategoria']) && isset($_POST['categoria'])) {
                $idCategoria = trim($_POST['idCategoria']);
                $categoria = trim($_POST['categoria']);

                if ($idCategoria != "" && $categoria != "") {
                    $resultado = $this->modelo->modificarCategoria($idCategoria, $categoria);

                    if ($resultado) {
                        echo "Categoria modificada correctamente";
                        echo "<br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    } else {
                        echo "Ha habido un error al modificar la categoria";
                        echo "<br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    }
                } else {
                    echo "No se ha introducido ningun dato";
                    echo "<br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }
            } else {
                echo "Hay algun campo vacio que provoca error";
                echo "<br>";
                echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
            }
        }

        //elimina una categoria a partir del id recibido por la url
        function borrarCategoria()
        {
            if (isset($_GET['id'])) {
                $idCategoria = $_GET['id'];

                if ($idCategoria != "") {
                    $resultado = $this->modelo->borrarCategoria($idCategoria);

                    if ($resultado) {
                        echo "Categoria borrada correctamente";
                        echo "<br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    } else {
                        echo "<br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    }
                } else {
                    echo "No se ha introducido ningun dato";
                    echo "<br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }
            }
        }

        //recoge los datos del formulario y guarda una carta normal nueva
        function guardarCartas()
        {
            if (isset($_POST['categoria']) && isset($_POST['nombre']) && isset($_POST['mensaje']) && isset($_POST['foto'])) {
                $idCategoria = trim($_POST['categoria']);
                $nombreCarta = trim($_POST['nombre']);
                $mensajeCarta = trim($_POST['mensaje']);
                $fotoCarta = trim($_POST['foto']);

                if ($idCategoria != "" && $nombreCarta != "" && $mensajeCarta != "" && $fotoCarta != "") {
                    $resultado = $this->modelo->guardarCartas($idCategoria, $nombreCarta, $mensajeCarta, $fotoCarta);

                    if ($resultado) {
                        echo "Carta añadida correctamente";
                        echo "<br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=listarCartas'>Siguiente</a>";
                    } else {
                        echo "Ha habido un error al insertar la carta";
                        echo "<br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=listarCategorias'>Volver</a>";
                    }
                } else {
                    echo "No se ha introducido ningun dato";
                    echo "<br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=listarCategorias'>Volver</a>";
                }
            } else {
                echo "Hay algun campo vacio que provoca error";
                echo "<br>";
                echo "<a href='index.php?controlador=C_Cartas&metodo=listarCategorias'>Volver</a>";
            }
        }

        //saca todas las cartas para poder elegir a cual asociar la opuesta
        function listarCartas()
        {
            $this->vista = __DIR__ . "/../vista/v_guardarCartasOpuestas.php";

            $datos = $this->modelo->listarCartas();

            return $datos;
        }

        //guarda una carta opuesta asociada a una carta normal
        function guardarCartasOpuestas()
        {
            if (isset($_POST['carta']) && isset($_POST['nombre']) && isset($_POST['mensaje']) && isset($_POST['foto'])) {
                $idCarta = trim($_POST['carta']);
                $nombreCarta = trim($_POST['nombre']);
                $mensajeCarta = trim($_POST['mensaje']);
                $fotoCarta = trim($_POST['foto']);

                if ($idCarta != "" && $nombreCarta != "" && $mensajeCarta != "" && $fotoCarta != "") {
                    $resultado = $this->modelo->guardarCartasOpuestas($idCarta, $nombreCarta, $mensajeCarta, $fotoCarta);

                    if ($resultado) {
                        echo "Carta opuesta añadida correctamente";
                        echo "<br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Inicio</a>";
                    } else {
                        echo "Ha habido un error al insertar la carta opuesta";
                        echo "<br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=listarCartas'>Volver</a>";
                    }
                } else {
                    echo "No se ha introducido ningun dato";
                    echo "<br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=listarCartas'>Volver</a>";
                }
            } else {
                echo "Hay algun campo vacio que provoca error";
                echo "<br>";
                echo "<a href='index.php?controlador=C_Cartas&metodo=listarCartas'>Volver</a>";
            }
        }

        //muestra todas las cartas que pertenecen a una categoria concreta
        function verCartasCategoria()
        {
            if (isset($_GET['id'])) {
                $idCategoria = $_GET['id'];

                if ($idCategoria != "") {
                    $this->vista = __DIR__ . "/../vista/v_listarCartas.php";

                    $datos = $this->modelo->listarCartasCategoria($idCategoria);

                    return $datos;
                } else {
                    echo "No se ha introducido ningun dato";
                    echo "<br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }
            }
        }

        //obtiene los datos de una carta y carga el formulario para editarla
        function v_editarCarta()
        {
            if (isset($_GET['id'])) {
                $idCarta = $_GET['id'];

                if ($idCarta != "") {
                    $this->vista = __DIR__ . "/../vista/v_editarCarta.php";

                    $datos = $this->modelo->obtenerCarta($idCarta);

                    return $datos;
                } else {
                    echo "No se ha introducido ningun dato";
                    echo "<br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }
            }
        }

        //guarda los cambios realizados sobre una carta normal
        function editarCarta()
        {
            if (isset($_POST['idCarta']) && isset($_POST['idCategoria']) && isset($_POST['nombre']) && isset($_POST['mensaje']) && isset($_POST['foto'])) {
                $idCarta = trim($_POST['idCarta']);
                $idCategoria = trim($_POST['idCategoria']);
                $nombreCarta = trim($_POST['nombre']);
                $mensajeCarta = trim($_POST['mensaje']);
                $fotoCarta = trim($_POST['foto']);

                if ($idCarta != "" && $idCategoria != "" && $nombreCarta != "" && $mensajeCarta != "" && $fotoCarta != "") {
                    $resultado = $this->modelo->modificarCarta($idCarta, $nombreCarta, $mensajeCarta, $fotoCarta);

                    if ($resultado) {
                        echo "Carta modificada correctamente";
                        echo "<br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=verCartasCategoria&id=" . $idCategoria . "'>Volver</a>";
                    } else {
                        echo "Ha habido un error al modificar la carta";
                        echo "<br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    }
                } else {
                    echo "No se ha introducido ningun dato";
                    echo "<br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }
            } else {
                echo "Hay algun campo vacio que provoca error";
                echo "<br>";
                echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
            }
        }

        //borra una carta normal usando el id que llega por la url
        function borrarCarta()
        {
            if (isset($_GET['id'])) {
                $idCarta = $_GET['id'];

                if ($idCarta != "") {
                    $resultado = $this->modelo->borrarCarta($idCarta);

                    if ($resultado) {
                        echo "Carta borrada correctamente";
                        echo "<br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    } else {
                        echo "<br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    }
                } else {
                    echo "No se ha introducido ningun dato";
                    echo "<br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }
            }
        }

        //muestra las cartas opuestas asociadas a una carta concreta
        function verCartasOpuestas()
        {
            if (isset($_GET['id'])) {
                $idCarta = $_GET['id'];

                if ($idCarta != "") {
                    $this->vista = __DIR__ . "/../vista/v_listarCartasOpuestas.php";

                    $datos = $this->modelo->listarCartasOpuestas($idCarta);

                    return $datos;
                } else {
                    echo "No se ha introducido ningun dato";
                    echo "<br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }
            }
        }

        //busca una carta opuesta por su id y abre el formulario de edicion
        function v_editarCartaOpuesta()
        {
            if (isset($_GET['id'])) {
                $idCartaOpuesta = $_GET['id'];

                if ($idCartaOpuesta != "") {
                    $this->vista = __DIR__ . "/../vista/v_editarCartaOpuesta.php";

                    $datos = $this->modelo->obtenerCartaOpuesta($idCartaOpuesta);

                    return $datos;
                } else {
                    echo "No se ha introducido ningun dato";
                    echo "<br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }
            }
        }

        //actualiza los datos de una carta opuesta en la base de datos
        function editarCartaOpuesta()
        {
            if (isset($_POST['idCartaOpuesta']) && isset($_POST['idCarta']) && isset($_POST['nombre']) && isset($_POST['mensaje']) && isset($_POST['foto'])) {
                $idCartaOpuesta = trim($_POST['idCartaOpuesta']);
                $idCarta = trim($_POST['idCarta']);
                $nombreCarta = trim($_POST['nombre']);
                $mensajeCarta = trim($_POST['mensaje']);
                $fotoCarta = trim($_POST['foto']);

                if ($idCartaOpuesta != "" && $idCarta != "" && $nombreCarta != "" && $mensajeCarta != "" && $fotoCarta != "") {
                    $resultado = $this->modelo->modificarCartaOpuesta($idCartaOpuesta, $nombreCarta, $mensajeCarta, $fotoCarta);

                    if ($resultado) {
                        echo "Carta opuesta modificada correctamente";
                        echo "<br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=verCartasOpuestas&id=" . $idCarta . "'>Volver</a>";
                    } else {
                        echo "Ha habido un error al modificar la carta opuesta";
                        echo "<br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    }
                } else {
                    echo "No se ha introducido ningun dato";
                    echo "<br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }
            } else {
                echo "Hay algun campo vacio que provoca error";
                echo "<br>";
                echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
            }
        }

        //elimina una carta opuesta a partir del id recibido por la url
        function borrarCartaOpuesta()
        {
            if (isset($_GET['id'])) {
                $idCartaOpuesta = $_GET['id'];

                if ($idCartaOpuesta != "") {
                    $resultado = $this->modelo->borrarCartaOpuesta($idCartaOpuesta);

                    if ($resultado) {
                        echo "Carta opuesta borrada correctamente";
                        echo "<br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    } else {
                        echo "<br>";
                        echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                    }
                } else {
                    echo "No se ha introducido ningun dato";
                    echo "<br>";
                    echo "<a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>";
                }
            }
        }

        //api que devuelve categorias y dificultades en json para el cuadro de inicio
        function apiConfiguracion()
        {
            header('Content-Type: application/json; charset=utf-8');
            try {
                $categorias = $this->modelo->listarCategorias();
                $dificultades = $this->modelo->listarDificultades();

                echo json_encode([
                    'categorias'   => $categorias,
                    'dificultades' => $dificultades
                ]);
                exit;
            } catch (Throwable $e) {
                http_response_code(500);
                echo json_encode(['error' => $e->getMessage()]);
                exit;
            }
        }

        //api que devuelve las cartas y sus opuestas segun la categoria
        function apiCartasCategoria()
        {
            header('Content-Type: application/json; charset=utf-8');
            try {
                $categoria = isset($_POST['idCategoria']) ? (int) $_POST['idCategoria'] : 0;
                if ($categoria <= 0) {
                    throw new Exception("No se ha recibido una categoria valida");
                }

                $datos = $this->modelo->cartasCategoria($categoria);
                echo json_encode($datos);
                exit;
            } catch (Throwable $e) {
                http_response_code(400);
                echo json_encode(['error' => $e->getMessage()]);
                exit;
            }
        }
    }
?>