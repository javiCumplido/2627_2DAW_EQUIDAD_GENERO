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

        //carga las categorias en la pantalla de inicio del administrador
        function inicio()
        {
            $datos = $this->modelo->listarCategorias();

            $this->vista = __DIR__ . "/../vista/v-inicio.php";
            return $datos;
        }

        //abre la vista del formulario para crear una categoria
        function v_guardarCategoria()
        {
            $this->vista = __DIR__ . "/../vista/v-guardar-categoria.php";
        }

        //carga la vista del listado de cartas
        function v_listarCartas()
        {
            $this->vista = __DIR__ . "/../vista/v-listar-cartas.php";
        }

        //carga la vista del listado de cartas opuestas
        function v_listarCartasOpuestas()
        {
            $this->vista = __DIR__ . "/../vista/v-listar-cartas-opuestas.php";
        }

        //recibe el nombre del formulario y guarda la categoria nueva
        function guardarCategoria()
        {
            //solo los administradores pueden guardar, editar o borrar
            if (!$this->requiereAdmin()) {
                return;
            }

            if (isset($_POST['categoria'])) {
                $categoria = trim($_POST['categoria']);

                if ($categoria != "") {
                    $resultado = $this->modelo->guardarCategoria($categoria);

                    if ($resultado) {
                        $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
                        $_SESSION["mensaje"] = "Categoría añadida correctamente";
                        $this->vista = __DIR__ . "/../vista/v-correcto.php";
                    } else {
                        $_SESSION["error"] = "Ha habido un error al añadir la categoría" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                        $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                        $this->vista = __DIR__ . "/../vista/v-error.php";
                    }
                } else {
                    $_SESSION["error"] = "No se ha introducido ningún dato";
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            }
        }

        //obtiene todas las categorias y las manda al formulario de añadir cartas
        function listarCategorias()
        {
            $this->vista = __DIR__ . "/../vista/v-guardar-cartas.php";
            $datos = $this->modelo->listarCategorias();

            return $datos;
        }

        //busca una categoria por su id y carga el formulario para editarla
        function v_editarCategoria()
        {
            if (isset($_GET['id'])) {
                $idCategoria = $_GET['id'];

                if ($idCategoria != "") {
                    $this->vista = __DIR__ . "/../vista/v-editar-categoria.php";
                    $datos = $this->modelo->obtenerCategoria($idCategoria);

                    return $datos;
                } else {
                    $_SESSION["error"] = "No se ha introducido ningún dato";
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            }
        }

        //actualiza el nombre de la categoria en la base de datos
        function editarCategoria()
        {
            //solo los administradores pueden guardar, editar o borrar
            if (!$this->requiereAdmin()) {
                return;
            }

            if (isset($_POST['idCategoria']) && isset($_POST['categoria'])) {
                $idCategoria = trim($_POST['idCategoria']);
                $categoria = trim($_POST['categoria']);

                if ($idCategoria != "" && $categoria != "") {
                    $resultado = $this->modelo->modificarCategoria($idCategoria, $categoria);

                    if ($resultado) {
                        $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
                        $_SESSION["mensaje"] = "Categoría modificada correctamente";
                        $this->vista = __DIR__ . "/../vista/v-correcto.php";
                    } else {
                        $_SESSION["error"] = "Ha habido un error al modificar la categoría" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                        $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                        $this->vista = __DIR__ . "/../vista/v-error.php";
                    }
                } else {
                    $_SESSION["error"] = "No se ha introducido ningún dato";
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            } else {
                $_SESSION["error"] = "Hay algún campo vacío que provoca error";
                $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                $this->vista = __DIR__ . "/../vista/v-error.php";
            }
        }

        //elimina una categoria a partir del id recibido por la url
        function borrarCategoria()
        {
            //solo los administradores pueden guardar, editar o borrar
            if (!$this->requiereAdmin()) {
                return;
            }

            if (isset($_POST['id'])) {
                $idCategoria = $_POST['id'];

                if ($idCategoria != "") {
                    $resultado = $this->modelo->borrarCategoria($idCategoria);

                    if ($resultado) {
                        $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
                        $_SESSION["mensaje"] = "Categoría borrada correctamente";
                        $this->vista = __DIR__ . "/../vista/v-correcto.php";
                    } else {
                        $_SESSION["error"] = "Ha habido un error al borrar la categoría" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                        $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                        $this->vista = __DIR__ . "/../vista/v-error.php";
                    }
                } else {
                    $_SESSION["error"] = "No se ha introducido ningún dato";
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            } else {
                $_SESSION["error"] = "No se ha introducido ningún dato";
                $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                $this->vista = __DIR__ . "/../vista/v-error.php";
            }
        }

        //recoge los datos del formulario y guarda una carta normal nueva
        function guardarCartas()
        {
            //solo los administradores pueden guardar, editar o borrar
            if (!$this->requiereAdmin()) {
                return;
            }

            if (isset($_POST['categoria']) && isset($_POST['nombre']) && isset($_POST['mensaje']) && isset($_FILES["foto"]) && $_FILES["foto"]["error"] === UPLOAD_ERR_OK) {
                $idCategoria = trim($_POST['categoria']);
                $nombreCarta = trim($_POST['nombre']);
                $mensajeCarta = trim($_POST['mensaje']);
                $foto = $_FILES['foto'];

                $tamañoMax = 2 * 1024 * 1024;

                if ($idCategoria != "" && $nombreCarta != "" && $mensajeCarta != "") {
                    if ($foto['size'] < $tamañoMax) {
                        $finfo = new finfo(FILEINFO_MIME_TYPE);
                        $mimeType = $finfo->file($foto['tmp_name']);
                        $permitidos = [
                            'image/jpeg' => 'jpg',
                            'image/png'  => 'png',
                            'image/webp' => 'webp'
                        ];

                        if (array_key_exists($mimeType, $permitidos)) {
                            $directorioDestino = 'img/uploads/cartas/';
                            if (!is_dir($directorioDestino)) {
                                mkdir($directorioDestino, 0755, true);
                            }

                            $extension = $permitidos[$mimeType];
                            $nombreUnico = uniqid('carta_', true) . '.' . $extension;
                            $rutaFinal = $directorioDestino . $nombreUnico;

                            if (move_uploaded_file($foto['tmp_name'], $rutaFinal)) {
                                $resultado = $this->modelo->guardarCartas($idCategoria, $nombreCarta, $mensajeCarta, $rutaFinal);

                                if ($resultado) {
                                    $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
                                    $_SESSION["mensaje"] = "Carta añadida correctamente";
                                    $this->vista = __DIR__ . "/../vista/v-correcto.php";
                                } else {
                                    $_SESSION["error"] = "Ha habido un error al añadir la carta" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                                    $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                                    $this->vista = __DIR__ . "/../vista/v-error.php";
                                }
                            } else {
                                $_SESSION["error"] = "Error al guardar la foto" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                                $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                                $this->vista = __DIR__ . "/../vista/v-error.php";
                            }
                        } else {
                            $_SESSION["error"] = "Error al guardar la foto" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                            $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                            $this->vista = __DIR__ . "/../vista/v-error.php";
                        }
                    } else {
                        $_SESSION["error"] = "Error al guardar la foto" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                        $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                        $this->vista = __DIR__ . "/../vista/v-error.php";
                    }
                } else {
                    $_SESSION["error"] = "No se ha introducido ningún dato";
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            } else {
                $_SESSION["error"] = "Hay algún campo vacío que provoca error";
                $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                $this->vista = __DIR__ . "/../vista/v-error.php";
            }
        }

        //saca todas las cartas para poder elegir a cual asociar la opuesta
        function listarCartas()
        {
            $this->vista = __DIR__ . "/../vista/v-guardar-cartas-opuestas.php";

            $datos = $this->modelo->listarCartas();

            return $datos;
        }

        //guarda una carta opuesta asociada a una carta normal
        function guardarCartasOpuestas()
        {
            //solo los administradores pueden guardar, editar o borrar
            if (!$this->requiereAdmin()) {
                return;
            }

            if (isset($_POST['carta']) && isset($_POST['nombre']) && isset($_POST['mensaje']) && isset($_FILES["foto"]) && $_FILES["foto"]["error"] === UPLOAD_ERR_OK) {
                $idCarta = trim($_POST['carta']);
                $nombreCarta = trim($_POST['nombre']);
                $mensajeCarta = trim($_POST['mensaje']);
                $foto = $_FILES['foto'];

                $tamañoMax = 2 * 1024 * 1024;

                if ($idCarta != "" && $nombreCarta != "" && $mensajeCarta != "") {
                    if ($foto['size'] < $tamañoMax) {
                        $finfo = new finfo(FILEINFO_MIME_TYPE);
                        $mimeType = $finfo->file($foto['tmp_name']);
                        $permitidos = [
                            'image/jpeg' => 'jpg',
                            'image/png'  => 'png',
                            'image/webp' => 'webp'
                        ];

                        if (array_key_exists($mimeType, $permitidos)) {
                            $directorioDestino = 'img/uploads/cartasOpuestas/';
                            if (!is_dir($directorioDestino)) {
                                mkdir($directorioDestino, 0755, true);
                            }

                            $extension = $permitidos[$mimeType];
                            $nombreUnico = uniqid('carta_', true) . '.' . $extension;
                            $rutaFinal = $directorioDestino . $nombreUnico;

                            if (move_uploaded_file($foto['tmp_name'], $rutaFinal)) {
                                $resultado = $this->modelo->guardarCartasOpuestas($idCarta, $nombreCarta, $mensajeCarta, $rutaFinal);

                                if ($resultado) {
                                    $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
                                    $_SESSION["mensaje"] = "Carta añadida correctamente";
                                    $this->vista = __DIR__ . "/../vista/v-correcto.php";
                                } else {
                                    $_SESSION["error"] = "Ha habido un error al añadir la carta" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                                    $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                                    $this->vista = __DIR__ . "/../vista/v-error.php";
                                }
                            } else {
                                $_SESSION["error"] = "Error al guardar la foto" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                                $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                                $this->vista = __DIR__ . "/../vista/v-error.php";
                            }
                        } else {
                            $_SESSION["error"] = "Error al guardar la foto" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                            $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                            $this->vista = __DIR__ . "/../vista/v-error.php";
                        }
                    } else {
                        $_SESSION["error"] = "Error al guardar la foto" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                        $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                        $this->vista = __DIR__ . "/../vista/v-error.php";
                    }
                } else {
                    $_SESSION["error"] = "No se ha introducido ningún dato";
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            } else {
                $_SESSION["error"] = "Hay algún campo vacío que provoca error";
                $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                $this->vista = __DIR__ . "/../vista/v-error.php";
            }
        }

        //muestra todas las cartas que pertenecen a una categoria concreta
        function verCartasCategoria()
        {
            if (isset($_GET['id'])) {
                $idCategoria = $_GET['id'];

                if ($idCategoria != "") {
                    $this->vista = __DIR__ . "/../vista/v-listar-cartas.php";

                    $datos = $this->modelo->listarCartasCategoria($idCategoria);

                    return $datos;
                } else {
                    $_SESSION["error"] = "No se ha introducido ningún dato";
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            }
        }

        //obtiene los datos de una carta y carga el formulario para editarla
        function v_editarCarta()
        {
            if (isset($_GET['id'])) {
                $idCarta = $_GET['id'];

                if ($idCarta != "") {
                    $this->vista = __DIR__ . "/../vista/v-editar-carta.php";

                    $datos = $this->modelo->obtenerCarta($idCarta);

                    return $datos;
                } else {
                    $_SESSION["error"] = "No se ha introducido ningún dato";
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            }
        }

        //guarda los cambios realizados sobre una carta normal
        function editarCarta()
        {
            //solo los administradores pueden guardar, editar o borrar
            if (!$this->requiereAdmin()) {
                return;
            }

            if (isset($_POST['idCarta']) && isset($_POST['idCategoria']) && isset($_POST['nombre']) && isset($_POST['mensaje']) && isset($_POST['fotoActual'])) {
                $idCarta = trim($_POST['idCarta']);
                $idCategoria = trim($_POST['idCategoria']);
                $nombreCarta = trim($_POST['nombre']);
                $mensajeCarta = trim($_POST['mensaje']);
                $fotoCarta = trim($_POST['fotoActual']);

                if ($idCarta != "" && $idCategoria != "" && $nombreCarta != "" && $mensajeCarta != "" && $fotoCarta != "") {
                    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] === UPLOAD_ERR_OK) {
                        $foto = $_FILES['foto'];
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
                                $directorioDestino = 'img/uploads/cartas/';
                                if (!is_dir($directorioDestino)) {
                                    mkdir($directorioDestino, 0755, true);
                                }

                                $extension = $permitidos[$mimeType];
                                $nombreUnico = uniqid('carta_', true) . '.' . $extension;
                                $rutaFinal = $directorioDestino . $nombreUnico;

                                if (move_uploaded_file($foto['tmp_name'], $rutaFinal)) {
                                    $fotoCarta = $rutaFinal;
                                } else {
                                    $_SESSION["error"] = "Error al guardar la foto" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                                    $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                                    $this->vista = __DIR__ . "/../vista/v-error.php";
                                    return;
                                }
                            } else {
                                $_SESSION["error"] = "Error al guardar la foto" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                                $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                                $this->vista = __DIR__ . "/../vista/v-error.php";
                                return;
                            }
                        } else {
                            $_SESSION["error"] = "Error al guardar la foto" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                            $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                            $this->vista = __DIR__ . "/../vista/v-error.php";
                            return;
                        }
                    }

                    $resultado = $this->modelo->modificarCarta($idCarta, $nombreCarta, $mensajeCarta, $fotoCarta);

                    if ($resultado) {
                        $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
                        $_SESSION["mensaje"] = "Carta modificada correctamente";
                        $this->vista = __DIR__ . "/../vista/v-correcto.php";
                    } else {
                        $_SESSION["error"] = "Ha habido un error al modificar la carta" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                        $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                        $this->vista = __DIR__ . "/../vista/v-error.php";
                    }
                } else {
                    $_SESSION["error"] = "No se ha introducido ningún dato";
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            } else {
                $_SESSION["error"] = "Hay algún campo vacío que provoca error";
                $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                $this->vista = __DIR__ . "/../vista/v-error.php";
            }
        }

        //borra una carta normal usando el id que llega por la url
        function borrarCarta()
        {
            //solo los administradores pueden guardar, editar o borrar
            if (!$this->requiereAdmin()) {
                return;
            }

            if (isset($_POST['id'])) {
                $idCarta = $_POST['id'];

                if ($idCarta != "") {
                    $resultado = $this->modelo->borrarCarta($idCarta);

                    if ($resultado) {
                        $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
                        $_SESSION["mensaje"] = "Carta borrada correctamente";
                        $this->vista = __DIR__ . "/../vista/v-correcto.php";
                    } else {
                        $_SESSION["error"] = "Error al borrar carta" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                        $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                        $this->vista = __DIR__ . "/../vista/v-error.php";
                    }
                } else {
                    $_SESSION["error"] = "No se ha introducido ningún dato";
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            } else {
                $_SESSION["error"] = "No se ha introducido ningún dato";
                $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                $this->vista = __DIR__ . "/../vista/v-error.php";
            }
        }

        //muestra las cartas opuestas asociadas a una carta concreta
        function verCartasOpuestas()
        {
            if (isset($_GET['id'])) {
                $idCarta = $_GET['id'];

                if ($idCarta != "") {
                    $this->vista = __DIR__ . "/../vista/v-listar-cartas-opuestas.php";

                    $datos = $this->modelo->listarCartasOpuestas($idCarta);

                    return $datos;
                } else {
                    $_SESSION["error"] = "No se ha introducido ningún dato";
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            }
        }

        //busca una carta opuesta por su id y abre el formulario de edicion
        function v_editarCartaOpuesta()
        {
            if (isset($_GET['id'])) {
                $idCartaOpuesta = $_GET['id'];

                if ($idCartaOpuesta != "") {
                    $this->vista = __DIR__ . "/../vista/v-editar-carta-opuesta.php";

                    $datos = $this->modelo->obtenerCartaOpuesta($idCartaOpuesta);

                    return $datos;
                } else {
                    $_SESSION["error"] = "No se ha introducido ningún dato";
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            }
        }

        //actualiza los datos de una carta opuesta en la base de datos
        function editarCartaOpuesta()
        {
            //solo los administradores pueden guardar, editar o borrar
            if (!$this->requiereAdmin()) {
                return;
            }

            if (isset($_POST['idCartaOpuesta']) && isset($_POST['idCarta']) && isset($_POST['nombre']) && isset($_POST['mensaje']) && isset($_POST['fotoActual'])) {
                $idCartaOpuesta = trim($_POST['idCartaOpuesta']);
                $idCarta = trim($_POST['idCarta']);
                $nombreCarta = trim($_POST['nombre']);
                $mensajeCarta = trim($_POST['mensaje']);
                $fotoCarta = trim($_POST['fotoActual']);

                if ($idCartaOpuesta != "" && $idCarta != "" && $nombreCarta != "" && $mensajeCarta != "" && $fotoCarta != "") {
                    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] === UPLOAD_ERR_OK) {
                        $foto = $_FILES['foto'];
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
                                $directorioDestino = 'img/uploads/cartas/';
                                if (!is_dir($directorioDestino)) {
                                    mkdir($directorioDestino, 0755, true);
                                }

                                $extension = $permitidos[$mimeType];
                                $nombreUnico = uniqid('carta_', true) . '.' . $extension;
                                $rutaFinal = $directorioDestino . $nombreUnico;

                                if (move_uploaded_file($foto['tmp_name'], $rutaFinal)) {
                                    $fotoCarta = $rutaFinal;
                                } else {
                                    $_SESSION["error"] = "Error al guardar la foto" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                                    $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                                    $this->vista = __DIR__ . "/../vista/v-error.php";
                                    return;
                                }
                            } else {
                                $_SESSION["error"] = "Error al guardar la foto" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                                $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                                $this->vista = __DIR__ . "/../vista/v-error.php";
                                return;
                            }
                        } else {
                            $_SESSION["error"] = "Error al guardar la foto" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                            $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                            $this->vista = __DIR__ . "/../vista/v-error.php";
                            return;
                        }
                    }

                    $resultado = $this->modelo->modificarCartaOpuesta($idCartaOpuesta, $nombreCarta, $mensajeCarta, $fotoCarta);

                    if ($resultado) {
                        $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
                        $_SESSION["mensaje"] = "Carta modificada correctamente";
                        $this->vista = __DIR__ . "/../vista/v-correcto.php";
                    } else {
                        $_SESSION["error"] = "Ha habido un error al modificar la carta" . ($this->modelo->error ? ": " . $this->modelo->error : "");
                        $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                        $this->vista = __DIR__ . "/../vista/v-error.php";
                    }
                } else {
                    $_SESSION["error"] = "No se ha introducido ningún dato";
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            } else {
                $_SESSION["error"] = "Hay algún campo vacío que provoca error";
                $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                $this->vista = __DIR__ . "/../vista/v-error.php";
            }
        }

        //elimina una carta opuesta a partir del id recibido por la url
        function borrarCartaOpuesta()
        {
            //solo los administradores pueden guardar, editar o borrar
            if (!$this->requiereAdmin()) {
                return;
            }

            if (isset($_POST['id'])) {
                $idCartaOpuesta = $_POST['id'];

                if ($idCartaOpuesta != "") {
                    $resultado = $this->modelo->borrarCartaOpuesta($idCartaOpuesta);

                    if ($resultado) {
                        $_SESSION["urlDestino"] = "index.php?controlador=C_Cartas&metodo=inicio";
                        $_SESSION["mensaje"] = "Carta opuesta borrada correctamente";
                        $this->vista = __DIR__ . "/../vista/v-correcto.php";
                    } else {
                        $_SESSION["error"] = "No se ha introducido ningún dato";
                        $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                        $this->vista = __DIR__ . "/../vista/v-error.php";
                    }
                } else {
                    $_SESSION["error"] = "No se ha introducido ningún dato";
                    $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                    $this->vista = __DIR__ . "/../vista/v-error.php";
                }
            } else {
                $_SESSION["error"] = "No se ha introducido ningún dato";
                $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
                $this->vista = __DIR__ . "/../vista/v-error.php";
            }
        }

        //api que devuelve categorias y dificultades en json para el cuadro de inicio
        function apiConfiguracion()
        {
            if (ob_get_length()) {
                ob_clean();
            }
            header('Content-Type: application/json; charset=utf-8');
            try {
                $categorias = $this->modelo->listarCategorias();
                $dificultades = $this->modelo->listarDificultades();

                if ($categorias === false) {
                    $categorias = [];
                }
                if ($dificultades === false) {
                    $dificultades = [];
                }

                echo json_encode([
                    'categorias'   => $categorias,
                    'dificultades' => $dificultades
                ], JSON_UNESCAPED_UNICODE);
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
            if (ob_get_length()) {
                ob_clean();
            }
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