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
        <title>Editar Carta Opuesta</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>

        <!-- Main -->
        <main class="contenedor-formulario">

            <div class="tarjeta-formulario">

                <!-- Titulo y subtitulo-->
                <h1>EDITAR CARTA OPUESTA</h1>
                <p class="subtitulo-formulario">Modifica los datos de esta carta opuesta</p>

                <form action="index.php?controlador=C_Cartas&metodo=editarCartaOpuesta" method="POST">

                    <!-- Ids que necesita para mostrar el listado -->
                    <input type="hidden" name="idCartaOpuesta" value="<?php echo $datos['idCartaOpuesta']; ?>">
                    <input type="hidden" name="idCarta" value="<?php echo $datos['idCarta']; ?>">

                    <!-- Nombre -->
                    <div class="campo-formulario">
                        <label for="nombre">Nombre:</label>
                        <input type="text" name="nombre" id="nombre" value="<?php echo $datos['nombre']; ?>">
                    </div>

                    <!-- Mensaje -->
                    <div class="campo-formulario">
                        <label for="mensaje">Mensaje:</label>
                        <input type="text" name="mensaje" id="mensaje" value="<?php echo $datos['mensaje']; ?>">
                    </div>

                    <!-- Foto -->
                    <div class="campo-formulario">
                        <label for="foto">Foto (URL):</label>
                        <input type="text" name="foto" id="foto" value="<?php echo $datos['foto']; ?>">
                    </div>

                    <div class="botones-formulario">
                        <input type="submit" value="Guardar" class="btn-guardar">

                        <a href="index.php?controlador=C_Cartas&metodo=verCartasOpuestas&id=<?php echo $datos['idCarta']; ?>" class="btn-volver">Volver</a>
                    </div>
                </form>
            </div>
        </main>
    </body>
</html>
