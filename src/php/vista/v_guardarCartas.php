<?php 
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if(($_SESSION['admin'] ?? false) !== true){
        $_SESSION["error"] = "No puedes acceder a esta página";
        $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
        require __DIR__ . '\v_error.php';
        exit;
    }
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Guardado de Cartas</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>

        <!-- Main -->
        <main class="contenedor-formulario">

            <div class="tarjeta-formulario">

                <!-- Titulo -->
                <h1>GUARDADO DE CARTAS</h1>
                <p class="subtitulo-formulario">Introduce los datos de la nueva carta</p>

                <!-- Formulario -->
                <form action="index.php?controlador=C_Cartas&metodo=guardarCartas" method="POST">

                    <!-- Categoria a seleccionar -->
                    <div class="campo-formulario">
                        <label for="categoria">Categorías:</label>
                        <select name="categoria" id="categoria">
                            <?php
                                //Bucle para mostrar todas las filas de la tabla categorias en el select
                                foreach($datos as $fila){
                                    echo "<option value='".$fila['idCategoria']."'>".$fila['nombre']."</option>";
                                }
                            ?>
                        </select>
                    </div>

                    <!-- Nombre de la carta -->
                    <div class="campo-formulario">
                        <label for="nombre">Nombre:</label>
                        <input type="text" name="nombre" id="nombre">
                    </div>

                    <!-- Mensaje -->
                    <div class="campo-formulario">
                        <label for="mensaje">Mensaje:</label>
                        <input type="text" name="mensaje" id="mensaje">
                    </div>

                    <!-- Foto (URL) -->
                    <div class="campo-formulario">
                        <label for="foto">Foto (URL):</label>
                        <input type="text" name="foto" id="foto">
                    </div>

                    <!-- Botones -->
                    <div class="botones-formulario">
                        <input type="submit" value="Guardar" class="btn-guardar">

                        <a href="index.php?controlador=C_Cartas&metodo=inicio" class="btn-volver">Volver</a>
                    </div>
                </form>
            </div>
        </main>
    </body>
</html>
