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
        <title>Añadir Categoría</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <!-- Esta no tiene cabecera -->
        <!-- Main -->
        <main class="contenedor-formulario">

            <div class="tarjeta-formulario">

                <!-- Titulo -->
                <h1>AÑADIR CATEGORÍA</h1>
                <p class="subtitulo-formulario">Introduce el nombre de la nueva categoría</p>

                <!-- Formulario  -->
                <form action="index.php?controlador=C_Cartas&metodo=guardarCategoria" method="POST">

                    <!-- Categoria -->
                    <div class="campo-formulario">
                        <label for="categoria">Categoría:</label>
                        <input type="text" name="categoria" id="categoria">
                    </div>

                    <!-- Botones -->
                    <div class="botones-formulario">

                        <!-- Boton guardar -->
                        <input type="submit" value="Guardar" class="btn-guardar">

                        <!-- Enlace volver -->
                        <a href="index.php?controlador=C_Cartas&metodo=inicio" class="btn-volver">Volver</a>

                    </div>
                </form>
            </div>
        </main>
    </body>
</html>
