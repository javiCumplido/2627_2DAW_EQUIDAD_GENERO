<?php 
    //inicia la sesion si no esta abierta
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    //solo permite el acceso a administradores
    if(($_SESSION['admin'] ?? false) !== true){
        $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
        require __DIR__ . '/v-acceso-denegado.php';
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
        <main class="contenedor-formulario">
            <div class="tarjeta-formulario">
                <h1>EDITAR CARTA OPUESTA</h1>
                <p class="subtitulo-formulario">Modifica los datos de esta carta opuesta</p>

                <!-- formulario para actualizar la carta opuesta -->
                <form action="index.php?controlador=C_Cartas&metodo=editarCartaOpuesta" method="POST" enctype="multipart/form-data">

                    <!-- ids ocultos necesarios para guardar y volver al listado -->
                    <input type="hidden" name="idCartaOpuesta" value="<?php echo $datos['id_carta_opuesta']; ?>">
                    <input type="hidden" name="idCarta" value="<?php echo $datos['id_carta']; ?>">
                    <input type="hidden" name="fotoActual" value="<?php echo htmlspecialchars($datos['foto']); ?>">

                    <div class="campo-formulario">
                        <label for="nombre">Nombre:</label>
                        <input type="text" name="nombre" id="nombre" value="<?php echo htmlspecialchars($datos['nombre']); ?>">
                    </div>

                    <div class="campo-formulario">
                        <label for="mensaje">Mensaje:</label>
                        <input type="text" name="mensaje" id="mensaje" value="<?php echo htmlspecialchars($datos['mensaje']); ?>">
                    </div>

                    <div class="campo-formulario">
                        <img src="<?php echo htmlspecialchars($datos['foto']); ?>" alt="Foto actual" width="120">
                        <label for="foto" class="cfg-btn-archivo">Elegir imagen</label>
                        <input type="file" id="foto" name="foto" accept="image/png, image/jpeg, image/webp" hidden>
                        <small>Máximo 2 MB.</small>
                    </div>

                    <div class="botones-formulario">
                        <input type="submit" value="Guardar" class="btn-guardar">
                        <a href="index.php?controlador=C_Cartas&metodo=verCartasOpuestas&id=<?php echo $datos['id_carta']; ?>" class="btn-volver">Volver</a>
                    </div>
                </form>
            </div>
        </main>
    </body>
</html>