<?php 
    //inicia la sesion si no esta abierta
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    //comprueba si el usuario es administrador y si no lo manda a la vista de error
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
        <title>Añadir Admin</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>

        <!-- contenedor principal del formulario -->
        <main class="contenedor-formulario">

            <div class="tarjeta-formulario">

                <!-- titulo y descripcion -->
                <h1>AÑADIR ADMIN</h1>
                <p class="subtitulo-formulario">Introduce los datos del nuevo admin</p>

                <!-- formulario que envia los datos al metodo crearAdmin por post -->
                <form action="index.php?controlador=C_Usuario&metodo=crearAdmin" method="POST">

                    <!-- campo para el nombre de usuario -->
                    <div class="campo-formulario">
                        <label for="nickname">Nickname:</label>
                        <input type="text" name="nickname" id="nickname">
                    </div>

                    <!-- campo para la contraseña -->
                    <div class="campo-formulario">
                        <label for="password">Contraseña:</label>
                        <input type="password" name="password" id="password">
                    </div>

                    <!-- botones para enviar o volver al listado de usuarios -->
                    <div class="botones-formulario">
                        <input type="submit" value="Guardar" class="btn-guardar">

                        <a href="index.php?controlador=C_Usuario&metodo=listarUsuarios" class="btn-volver">Volver</a>
                    </div>
                </form>
            </div>
        </main>
    </body>
</html>